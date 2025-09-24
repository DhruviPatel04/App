"use strict";

var util = __webpack_require__(/*! ./../utils */ "./node_modules/axios/lib/utils.js");

/**
 * Process given payload through one or multiple transformers
 *
 * @param {*} input      - The request/response data
 * @param {Array|Function} pipeline - One or multiple functions to transform the data
 * @param {Object} headers - The request/response headers
 * @returns {*} Transformed data
 */
module.exports = function runTransformers(input, pipeline, headers) {
  // No transformers → return as-is
  if (!pipeline) {
    return input;
  }

  // Ensure array
  var steps = util.isArray(pipeline) ? pipeline : [pipeline];

  // Pass through each transformer
  steps.forEach(function(exec) {
    if (typeof exec === "function") {
      input = exec(input, headers);
    }
  });

  return input;
};
