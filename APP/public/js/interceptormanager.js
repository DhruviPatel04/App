"use strict";

function HandlerQueue() {
  this.store = [];
}

HandlerQueue.prototype.add = function(onPass, onFail) {
  this.store.push({
    success: onPass,
    fail: onFail
  });
  return this.store.length - 1;
};

HandlerQueue.prototype.remove = function(idx) {
  if (this.store[idx]) {
    this.store[idx] = null;
  }
};

HandlerQueue.prototype.forEach = function(action) {
  this.store.forEach(function(item) {
    if (item !== null) {
      action(item);
    }
  });
};

module.exports = HandlerQueue;
/* ---------- HttpClient.js ---------- */