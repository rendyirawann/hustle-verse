package main

import (
	"encoding/json"
	"log"
	"sync"
)

// PlayerState represents a player's current state in the game.
type PlayerState struct {
	ID   string  `json:"id"`
	Name string  `json:"name"`
	X    float64 `json:"x"`
	Y    float64 `json:"y"`
	Room string  `json:"room,omitempty"`
}

// Hub maintains the set of active clients and broadcasts messages.
type Hub struct {
	clients    map[*Client]bool
	register   chan *Client
	unregister chan *Client
	broadcast  chan []byte
	mu         sync.RWMutex
}

// newHub creates a new Hub instance.
func newHub() *Hub {
	return &Hub{
		clients:    make(map[*Client]bool),
		register:   make(chan *Client),
		unregister: make(chan *Client),
		broadcast:  make(chan []byte, 256),
	}
}

// run starts the hub's main event loop.
func (h *Hub) run() {
	for {
		select {
		case client := <-h.register:
			h.mu.Lock()
			h.clients[client] = true
			h.mu.Unlock()
			log.Printf("Client registered: %s", client.id)

		case client := <-h.unregister:
			h.mu.Lock()
			if _, ok := h.clients[client]; ok {
				delete(h.clients, client)
				close(client.send)
			}
			h.mu.Unlock()
			log.Printf("Client unregistered: %s", client.id)

			// Broadcast player_left to remaining clients
			leftMsg := map[string]interface{}{
				"type": "player_left",
				"data": map[string]interface{}{
					"id": client.id,
				},
			}
			data, err := json.Marshal(leftMsg)
			if err == nil {
				h.broadcastMessage(data)
			}

		case message := <-h.broadcast:
			h.broadcastMessage(message)
		}
	}
}

// broadcastMessage sends a message to all connected clients.
func (h *Hub) broadcastMessage(message []byte) {
	h.mu.RLock()
	defer h.mu.RUnlock()

	for client := range h.clients {
		select {
		case client.send <- message:
		default:
			// Client buffer full, schedule removal
			go func(c *Client) {
				h.unregister <- c
			}(client)
		}
	}
}

// broadcastToOthers sends a message to all clients except the sender.
func (h *Hub) broadcastToOthers(message []byte, sender *Client) {
	h.mu.RLock()
	defer h.mu.RUnlock()

	for client := range h.clients {
		if client == sender {
			continue
		}
		select {
		case client.send <- message:
		default:
			go func(c *Client) {
				h.unregister <- c
			}(client)
		}
	}
}

// getPlayerList returns a list of all connected players' states.
func (h *Hub) getPlayerList() []PlayerState {
	h.mu.RLock()
	defer h.mu.RUnlock()

	players := make([]PlayerState, 0, len(h.clients))
	for client := range h.clients {
		if client.player.Name != "" {
			players = append(players, client.player)
		}
	}
	return players
}
