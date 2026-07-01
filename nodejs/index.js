'use strict';

const https = require('https');

const BASE_URL = 'https://api.bdgate.net';

class BDGate {
  constructor(apiKey) {
    if (!apiKey || (!apiKey.startsWith('bd_live_') && !apiKey.startsWith('bd_test_'))) {
      throw new Error('Invalid API key. Must start with bd_live_ or bd_test_');
    }
    this.apiKey = apiKey;
  }

  _request(method, path, body = null) {
    return new Promise((resolve, reject) => {
      const data = body ? JSON.stringify(body) : null;
      const options = {
        hostname: 'api.bdgate.net',
        path: '/api/v1' + path,
        method,
        headers: {
          'X-API-Key': this.apiKey,
          'Accept': 'application/json',
        },
      };
      if (data) {
        options.headers['Content-Type'] = 'application/json';
        options.headers['Content-Length'] = Buffer.byteLength(data);
      }

      const req = https.request(options, (res) => {
        let raw = '';
        res.on('data', chunk => raw += chunk);
        res.on('end', () => {
          try {
            const json = JSON.parse(raw);
            if (res.statusCode >= 200 && res.statusCode < 300) {
              resolve(json);
            } else {
              reject(new Error(json.error || `BDGate API error: ${res.statusCode}`));
            }
          } catch {
            reject(new Error('Invalid JSON response from BDGate API'));
          }
        });
      });

      req.on('error', reject);
      if (data) req.write(data);
      req.end();
    });
  }

  createCheckout(params) {
    const required = ['amount', 'order_id', 'callback_url'];
    for (const field of required) {
      if (!params[field]) throw new Error(`Missing required field: ${field}`);
    }
    return this._request('POST', '/checkout', params);
  }

  getCheckout(slug) {
    if (!slug) throw new Error('slug is required');
    return this._request('GET', `/checkout/${slug}`);
  }

  verify() {
    return this._request('GET', '/me');
  }
}

module.exports = BDGate;
