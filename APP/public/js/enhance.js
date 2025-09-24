"use strict";

/**
 * Enhance an existing Error object by attaching Axios-related metadata.
 *
 * @param {Error} errObj     - The original error instance
 * @param {Object} cfg       - Request configuration
 * @param {string|null} code - Error code (like ECONNABORTED)
 * @param {Object} req       - The originating request object
 * @param {Object} res       - The server response object (if any)
 * @returns {Error}          - Enhanced error instance
 */
module.exports = function refineError(errObj, cfg, code, req, res) {
  errObj.config = cfg;

  if (code) {
    errObj.code = code;
  }

  errObj.request = req;
  errObj.response = res;

  errObj.isAxiosError = true;

  // Custom serialization for debugging/logging
  errObj.toJSON = function serializeError() {
    return {
      message: this.message,
      name: this.name,
      stack: this.stack,
      config: this.config,
      code: this.code || null,
      status: this.response && this.response.status ? this.response.status : null
    };
  };

  return errObj;
};
