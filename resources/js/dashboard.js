/*
 |--------------------------------------------------------------------------
 | Dashboard scripts
 |--------------------------------------------------------------------------
 | Chart.js từ npm thay vì CDN (jsDelivr) — được pin version, cache được và
 | không tốn thêm round-trip mạng.
 */
import Chart from 'chart.js/auto';

window.Chart = Chart;
