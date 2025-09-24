"use strict";

var util = __webpack_require__(/*! ./../utils */ "./node_modules/axios/lib/utils.js");

module.exports = function joinConfig(baseSetup, newSetup) {
  newSetup = newSetup || {};
  var finalSetup = {};

  // strategies: some keys only come from new, some prefer new over base, some need deep merge
  var useFromNew = ['url', 'method', 'data'];
  var preferNew = ['baseURL','transformRequest','transformResponse','paramsSerializer','timeout',
                   'withCredentials','adapter','responseType','xsrfCookieName','xsrfHeaderName',
                   'onUploadProgress','onDownloadProgress','maxContentLength','maxBodyLength',
                   'validateStatus','maxRedirects','socketPath','httpAgent','httpsAgent','cancelToken'];

  // simple helper
  function assignIfDefined(key) {
    if (typeof newSetup[key] !== 'undefined') {
      finalSetup[key] = newSetup[key];
    }
  }

  // url, method, data → straight from new
  useFromNew.forEach(function(key) {
    assignIfDefined(key);
  });

  // headers → merge objects
  function deepMergeHeader(obj1, obj2) {
    return util.merge(obj1, obj2);
  }

  if (util.isPlainObject(newSetup.headers)) {
    finalSetup.headers = deepMergeHeader(baseSetup.headers, newSetup.headers);
  } else if (typeof newSetup.headers !== 'undefined') {
    finalSetup.headers = newSetup.headers;
  } else if (util.isPlainObject(baseSetup.headers)) {
    finalSetup.headers = deepMergeHeader(baseSetup.headers);
  }

  // params → deep merge
  if (util.isPlainObject(newSetup.params)) {
    finalSetup.params = util.merge(baseSetup.params, newSetup.params);
  } else if (typeof newSetup.params !== 'undefined') {
    finalSetup.params = newSetup.params;
  } else if (util.isPlainObject(baseSetup.params)) {
    finalSetup.params = util.merge(baseSetup.params);
  }

  // values where new overrides base
  preferNew.forEach(function(key) {
    if (typeof newSetup[key] !== 'undefined') {
      finalSetup[key] = newSetup[key];
    } else if (typeof baseSetup[key] !== 'undefined') {
      finalSetup[key] = baseSetup[key];
    }
  });

  // fallback: for other properties not handled yet
  var allKeys = Object.keys(baseSetup).concat(Object.keys(newSetup));
  allKeys.forEach(function(key) {
    if (typeof finalSetup[key] === 'undefined') {
      if (typeof newSetup[key] !== 'undefined') {
        finalSetup[key] = newSetup[key];
      } else if (typeof baseSetup[key] !== 'undefined') {
        finalSetup[key] = baseSetup[key];
      }
    }
  });

  return finalSetup;
};
