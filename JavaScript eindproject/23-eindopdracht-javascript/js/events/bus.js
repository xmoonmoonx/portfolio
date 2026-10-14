// js/events/bus.js

/**
 * EVENT BUS
 * ---------
 * Simple synchronous pub/sub system used for decoupled communication
 * between application modules.
 *
 * Responsibilities:
 * - allow modules to subscribe to named events
 * - immediately notify subscribers when events are published
 *
 * Characteristics:
 * - synchronous delivery (publish() calls subscribers immediately)
 * - no buffering, no replay, no async behavior
 * - events are fire-and-forget
 *
 * Used by:
 * - orchestrators to publish state transitions
 * - UI modules to react to changes
 * - stores to notify about mutations
 *
 * Does NOT:
 * - persist state
 * - guarantee delivery
 * - perform async scheduling
 *
 * If something breaks:
 * - events not firing -> check event names and subscribe order
 * - handlers firing twice -> check duplicate subscriptions
 */

const listeners = new Map();

export function subscribe(eventName, handler) {
  if (!listeners.has(eventName)) listeners.set(eventName, new Set());
  listeners.get(eventName).add(handler);

  // optional unsubscribe
  return () => listeners.get(eventName)?.delete(handler);
}

export function publish(eventName, payload) {
  const set = listeners.get(eventName);
  if (!set) return;
  for (const handler of set) handler(payload);
}
