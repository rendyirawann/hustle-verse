package main

import (
	"encoding/json"
	"log"
	"time"

	"github.com/google/uuid"
	"github.com/gorilla/websocket"
)

const (
	// Time allowed to write a message to the peer.
	writeWait = 10 * time.Second

	// Time allowed to read the next pong message from the peer.
	pongWait = 54 * time.Second

	// Send pings to peer with this period. Must be less than pongWait.
	pingPeriod = (pongWait * 9) / 10

	// Maximum message size allowed from peer.
	maxMessageSize = 4096
)

// IncomingMessage represents a message received from a client.
type IncomingMessage struct {
	Type string          `json:"type"`
	Data json.RawMessage `json:"data,omitempty"`
}

// JoinData holds data for a join message.
type JoinData struct {
	Name string `json:"name"`
}

// MoveData holds data for a move message.
type MoveData struct {
	X float64 `json:"x"`
	Y float64 `json:"y"`
}

// ChatData holds data for a chat message.
type ChatData struct {
	Message string `json:"message"`
}

// Client is a middleman between the WebSocket connection and the hub.
type Client struct {
	hub    *Hub
	conn   *websocket.Conn
	send   chan []byte
	id     string
	player PlayerState
}

// newClient creates a new Client instance.
func newClient(hub *Hub, conn *websocket.Conn) *Client {
	id := uuid.New().String()
	return &Client{
		hub:  hub,
		conn: conn,
		send: make(chan []byte, 256),
		id:   id,
		player: PlayerState{
			ID: id,
		},
	}
}

// readPump pumps messages from the WebSocket connection to the hub.
func (c *Client) readPump() {
	defer func() {
		c.hub.unregister <- c
		c.conn.Close()
	}()

	c.conn.SetReadLimit(maxMessageSize)
	c.conn.SetReadDeadline(time.Now().Add(pongWait))
	c.conn.SetPongHandler(func(string) error {
		c.conn.SetReadDeadline(time.Now().Add(pongWait))
		return nil
	})

	for {
		_, message, err := c.conn.ReadMessage()
		if err != nil {
			if websocket.IsUnexpectedCloseError(err, websocket.CloseGoingAway, websocket.CloseNormalClosure) {
				log.Printf("WebSocket error: %v", err)
			}
			break
		}

		c.handleMessage(message)
	}
}

// writePump pumps messages from the hub to the WebSocket connection.
func (c *Client) writePump() {
	ticker := time.NewTicker(pingPeriod)
	defer func() {
		ticker.Stop()
		c.conn.Close()
	}()

	for {
		select {
		case message, ok := <-c.send:
			c.conn.SetWriteDeadline(time.Now().Add(writeWait))
			if !ok {
				// The hub closed the channel.
				c.conn.WriteMessage(websocket.CloseMessage, []byte{})
				return
			}

			w, err := c.conn.NextWriter(websocket.TextMessage)
			if err != nil {
				return
			}
			w.Write(message)

			if err := w.Close(); err != nil {
				return
			}

		case <-ticker.C:
			c.conn.SetWriteDeadline(time.Now().Add(writeWait))
			if err := c.conn.WriteMessage(websocket.PingMessage, nil); err != nil {
				return
			}
		}
	}
}

// handleMessage processes an incoming message from the client.
func (c *Client) handleMessage(rawMsg []byte) {
	var msg IncomingMessage
	if err := json.Unmarshal(rawMsg, &msg); err != nil {
		log.Printf("Invalid message from %s: %v", c.id, err)
		return
	}

	switch msg.Type {
	case "join":
		c.handleJoin(msg.Data)
	case "move":
		c.handleMove(msg.Data)
	case "chat":
		c.handleChat(msg.Data)
	case "leave":
		c.hub.unregister <- c
	default:
		log.Printf("Unknown message type from %s: %s", c.id, msg.Type)
	}
}

// handleJoin processes a join message.
func (c *Client) handleJoin(data json.RawMessage) {
	var joinData JoinData
	if err := json.Unmarshal(data, &joinData); err != nil {
		log.Printf("Invalid join data from %s: %v", c.id, err)
		return
	}

	c.player.Name = joinData.Name
	c.player.X = 480
	c.player.Y = 270

	log.Printf("Player joined: %s (%s)", c.player.Name, c.id)

	// Send the current player list to the new player
	playerList := c.hub.getPlayerList()
	listMsg, _ := json.Marshal(map[string]interface{}{
		"type": "player_list",
		"data": playerList,
	})
	c.send <- listMsg

	// Broadcast player_joined to all other clients
	joinMsg, _ := json.Marshal(map[string]interface{}{
		"type": "player_joined",
		"data": map[string]interface{}{
			"id":   c.id,
			"name": c.player.Name,
			"x":    c.player.X,
			"y":    c.player.Y,
		},
	})
	c.hub.broadcastToOthers(joinMsg, c)
}

// handleMove processes a move message.
func (c *Client) handleMove(data json.RawMessage) {
	var moveData MoveData
	if err := json.Unmarshal(data, &moveData); err != nil {
		log.Printf("Invalid move data from %s: %v", c.id, err)
		return
	}

	c.player.X = moveData.X
	c.player.Y = moveData.Y

	moveMsg, _ := json.Marshal(map[string]interface{}{
		"type": "player_moved",
		"data": map[string]interface{}{
			"id": c.id,
			"x":  c.player.X,
			"y":  c.player.Y,
		},
	})
	c.hub.broadcast <- moveMsg
}

// handleChat processes a chat message.
func (c *Client) handleChat(data json.RawMessage) {
	var chatData ChatData
	if err := json.Unmarshal(data, &chatData); err != nil {
		log.Printf("Invalid chat data from %s: %v", c.id, err)
		return
	}

	chatMsg, _ := json.Marshal(map[string]interface{}{
		"type": "player_chat",
		"data": map[string]interface{}{
			"id":      c.id,
			"message": chatData.Message,
		},
	})
	c.hub.broadcast <- chatMsg
}
