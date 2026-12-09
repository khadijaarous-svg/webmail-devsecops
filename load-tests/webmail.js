import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '30s', target: 10 },
    { duration: '1m', target: 30 },
    { duration: '30s', target: 0 },
  ],
  thresholds: {
    http_req_duration: ['p(95)<1500'],
    http_req_failed: ['rate<0.05'],
  },
};

export default function () {
  const r = http.get(`${__ENV.TARGET || 'http://webmail:80'}/`);
  check(r, { 'status 200': (x) => x.status === 200 });
  sleep(1);
}