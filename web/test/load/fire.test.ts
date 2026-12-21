import http from 'k6/http';
import { check, sleep } from 'k6';
import type { Options } from 'k6/options';

const BASE_URL = __ENV.BASE_URL;
if (!BASE_URL)
   throw new Error('BASE_URL is not set');

export const options: Options = {
   vus: 5,
   duration: '20s',
   thresholds: {
      http_req_duration: ['p(95)<300'],
      http_req_failed: ['rate<0.01'],
      checks: ['rate>0.99'],
   }
};

export default function () {
   const res = http.get(`${BASE_URL}/health`);
   check(res, {
      'status is 200': (r) => r.status === 200,
   });
   sleep(1);
}
