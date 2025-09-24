"use strict";

/**
 * Construct an Error object with additional request/response context.
 *
 * @param {string} msg       - Error message
 * @param {Object} cfg       - Axios request configuration
 * @param {string|null} code - Error code (ECONNABORTED, etc.)
 * @param {Object} req       - The request object
 * @param {Object} res       - The response object (if available)
 * @returns {Error}          - Enhanced error object
 */
module.exports = function buildError(msg, cfg, code, req, res) {
  var err = new Error(msg);

  if (code) {
    err.code = code;
  }

  err.config = cfg;
  err.request = req;
  err.response = res;

  err.isAxiosError = true;

  // Attach a clean stack trace if available
  err.toJSON = function errorToJSON() {
    return {
      message: this.message,
      name: this.name,
      description: this.description,
      number: this.number,
      fileName: this.fileName,
      lineNumber: this.lineNumber,
      columnNumber: this.columnNumber,
      stack: this.stack,
      config: this.config,
      code: this.code,
      status: this.response && this.response.status ? this.response.status : null
    };
  };

  return err;
};
