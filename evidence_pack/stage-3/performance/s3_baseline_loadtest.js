import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 90,
  duration: '10m',
  thresholds: {
    http_req_duration: ['p(95)<800'],
    http_req_failed: ['rate<0.01'],
  },
};

export default function () {
  const res = http.post(
    'http://countries-alb-716369107.us-east-1.elb.amazonaws.com/query2.php',
    { selection: 'Q2' }
  );

  check(res, {
    'status is 200': (r) => r.status === 200,
    'has country data': (r) => r.body.length > 1000,
  });

  sleep(1);
}