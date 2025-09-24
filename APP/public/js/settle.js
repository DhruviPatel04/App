"use strict";

var generateError = __webpack_require__(/*! ./createError */ "./node_modules/axios/lib/core/createError.js");

/**
 * Decide whether to resolve or reject a request based on response status
 *
 * @param {Function} resolveFn - Function to resolve promise
 * @param {Function} rejectFn  - Function to reject promise
 * @param {Object} reply       - Response object from xhr/http adapter
 */
module.exports = function finalize(resolveFn, rejectFn, reply) {
  var validator = reply.config.validateStatus;

  // If no validateStatus provided → always resolve
  // Otherwise, check if status is within valid range
  if (!reply.status || !validator || validator(reply.status)) {
    resolveFn(reply);
    return;
  }

  // Reject with an error object when status is invalid
  rejectFn(
    generateError(
      "Request failed with status code " + reply.status,
      reply.config,
      null,
      reply.request,
      reply
    )
  );
};
