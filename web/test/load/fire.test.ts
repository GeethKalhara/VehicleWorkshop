import http from 'k6/http';
import { check, sleep } from 'k6';
import type { Options } from 'k6/options';

function Get(path: string): ReturnType<typeof http.get> {
   const baseUrl = __ENV.BASE_URL;
   if (!baseUrl)
      throw new Error('BASE_URL is not set');
   return http.get(`${baseUrl}${path}`)
}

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
   const res = Get('/health')
   check(res, {
      'status is 200': (r) => r.status === 200,
   });
   sleep(1);
}
