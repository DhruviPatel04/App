"use strict";

/* ---------- cancel/Abort.js ---------- */
function Abort(reason) {
  this.msg = reason;
}

Abort.prototype.stringify = function() {
  return "Abort" + (this.msg ? ": " + this.msg : "");
};

Abort.prototype.__ABORT__ = true;

module.exports = Abort;

/* ---------- cancel/AbortSignal.js ---------- */
"use strict";

var Abort = __webpack_require__(/*! ./Abort */ "./node_modules/axios/lib/cancel/Cancel.js");

function AbortSignal(executorFn) {
  if (typeof executorFn !== "function") {
    throw new TypeError("Executor must be a function.");
  }

  var triggerResolve;
  this.signal = new Promise(function(resolver) {
    triggerResolve = resolver;
  });

  var context = this;
  executorFn(function(reason) {
    if (context.cause) {
      return;
    }
    context.cause = new Abort(reason);
    triggerResolve(context.cause);
  });
}

AbortSignal.prototype.raiseIfTriggered = function() {
  if (this.cause) {
    throw this.cause;
  }
};

AbortSignal.generate = function() {
  var triggerFn;
  var token = new AbortSignal(function(run) {
    triggerFn = run;
  });
  return {
    token: token,
    abort: triggerFn
  };
};

module.exports = AbortSignal;

/* ---------- cancel/checkAbort.js ---------- */
"use strict";

module.exports = function(input) {
  return !!(input && input.__ABORT__);
};

/* ---------- core/HttpClient.js ---------- */
"use strict";

var utilFns = __webpack_require__(/*! ./../utils */ "./node_modules/axios/lib/utils.js");
var makeURL = __webpack_require__(/*! ../helpers/buildURL */ "./node_modules/axios/lib/helpers/buildURL.js");
var MiddlewareManager = __webpack_require__(/*! ./InterceptorManager */ "./node_modules/axios/lib/core/InterceptorManager.js");
var sendRequest = __webpack_require__(/*! ./dispatchRequest */ "./node_modules/axios/lib/core/dispatchRequest.js");
var combineConfigs = __webpack_require__(/*! ./mergeConfig */ "./node_modules/axios/lib/core/mergeConfig.js");

function HttpClient(baseCfg) {
  this.configDefaults = baseCfg;
  this.interceptors = {
    req: new MiddlewareManager(),
    res: new MiddlewareManager()
  };
}

HttpClient.prototype.run = function(cfg) {
  cfg = combineConfigs(this.configDefaults, cfg);

  var sequence = [];
  var chain = [sendRequest, undefined];
  var outcome = Promise.resolve(cfg);

  this.interceptors.req.forEach(function(handler) {
    sequence.unshift(handler.rejected, handler.resolved);
  });

  this.interceptors.res.forEach(function(handler) {
    sequence.push(handler.resolved, handler.rejected);
  });

  var allSteps = sequence.concat(chain);
  while (allSteps.length) {
    outcome = outcome.then(allSteps.shift(), allSteps.shift());
  }

  return outcome;
};

HttpClient.prototype.fetchUri = function(cfg) {
  if (!cfg.url) {
    return cfg.url;
  }
  return makeURL(cfg.url, cfg.params, cfg.paramsSerializer).replace(/^\?/, "");
};

utilFns.forEach(["get", "delete", "head", "options"], function(method) {
  HttpClient.prototype[method] = function(url, cfg) {
    return this.run(utilFns.merge(cfg || {}, {
      method: method,
      url: url
    }));
  };
});

utilFns.forEach(["post", "put", "patch"], function(method) {
  HttpClient.prototype[method] = function(url, payload, cfg) {
    return this.run(utilFns.merge(cfg || {}, {
      method: method,
      url: url,
      data: payload
    }));
  };
});

module.exports = HttpClient;
