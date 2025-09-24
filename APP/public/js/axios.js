"use strict";

var helpers = __webpack_require__(/*! ./../utils */ "./node_modules/axios/lib/utils.js");
var createURL = __webpack_require__(/*! ../helpers/buildURL */ "./node_modules/axios/lib/helpers/buildURL.js");
var HandlerQueue = __webpack_require__(/*! ./InterceptorManager */ "./node_modules/axios/lib/core/InterceptorManager.js");
var send = __webpack_require__(/*! ./dispatchRequest */ "./node_modules/axios/lib/core/dispatchRequest.js");
var joinConfig = __webpack_require__(/*! ./mergeConfig */ "./node_modules/axios/lib/core/mergeConfig.js");

function HttpEngine(baseSettings) {
  this.baseSettings = baseSettings;
  this.hooks = {
    before: new HandlerQueue(),
    after: new HandlerQueue()
  };
}

HttpEngine.prototype.run = function(settings) {
  if (typeof settings === "string") {
    settings = arguments[1] || {};
    settings.url = arguments[0];
  } else {
    settings = settings || {};
  }

  var finalCfg = joinConfig(this.baseSettings, settings);

  if (finalCfg.method) {
    finalCfg.method = finalCfg.method.toLowerCase();
  } else if (this.baseSettings.method) {
    finalCfg.method = this.baseSettings.method.toLowerCase();
  } else {
    finalCfg.method = "get";
  }

  var steps = [send, undefined];
  var task = Promise.resolve(finalCfg);

  this.hooks.before.forEach(function(handler) {
    steps.unshift(handler.success, handler.fail);
  });

  this.hooks.after.forEach(function(handler) {
    steps.push(handler.success, handler.fail);
  });

  while (steps.length) {
    task = task.then(steps.shift(), steps.shift());
  }

  return task;
};

HttpEngine.prototype.composeURL = function(cfg) {
  var finalCfg = joinConfig(this.baseSettings, cfg);
  return createURL(finalCfg.url, finalCfg.params, finalCfg.paramsSerializer).replace(/^\?/, "");
};

helpers.forEach(["get", "delete", "head", "options"], function(method) {
  HttpEngine.prototype[method] = function(link, opts) {
    return this.run(
      joinConfig(opts || {}, {
        method: method,
        url: link,
        data: (opts || {}).data
      })
    );
  };
});

helpers.forEach(["post", "put", "patch"], function(method) {
  HttpEngine.prototype[method] = function(link, payload, opts) {
    return this.run(
      joinConfig(opts || {}, {
        method: method,
        url: link,
        data: payload
      })
    );
  };
});

module.exports = HttpEngine;
