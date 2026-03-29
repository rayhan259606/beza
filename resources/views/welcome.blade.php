<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RootedWell Engagement Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8faf9; color: #2d4a43; }
        .card-shadow { box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        /* ছবির মতো লাইট বর্ডার এবং রাউন্ডেড কর্নার */
        .dashboard-container { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; background: white; }
    </style>
</head>
<body class="p-4 md:p-10">

    <div class="max-w-6xl mx-auto dashboard-container card-shadow">

        <div class="p-6 md:px-10 border-b border-gray-100 bg-white">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-[#1e5a4d]">RootedWell <span class="font-normal text-gray-500 text-xl">Engagement Dashboard</span></h1>
                    <p class="text-sm text-gray-400 mt-1 uppercase tracking-wider font-medium">Organisation: <span class="text-gray-600">ABC Corp</span></p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-400 font-medium">Date: August 2023</p>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-10 grid grid-cols-1 md:grid-cols-2 gap-12">

            <div class="space-y-12">
                <div class="text-center">
                    <h3 class="text-md font-bold text-gray-600 mb-8 uppercase tracking-wide">Engagement Score</h3>
                    <div class="relative w-72 h-36 mx-auto">
                        <canvas id="gaugeChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-end pb-1">
                            <span class="text-5xl font-bold text-[#2d4a43]" id="engagement_score_text" data-value="72">72%</span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-[#1e5a4d] bg-[#eef5f1] px-5 py-1.5 rounded-full mt-3">Moderate Risk</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <h3 class="text-md font-bold text-gray-600 mb-4 uppercase tracking-wide">Engagement Drivers</h3>
                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-sm mb-1.5 font-semibold text-gray-600"><span>Meaning</span></div>
                            <div class="w-full bg-gray-50 rounded-sm h-8 relative border border-gray-100">
                                <div class="bg-[#388e3c] h-full rounded-sm flex items-center justify-end pr-4" style="width: 80%">
                                    <span class="text-white text-xs font-bold">80%</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1.5 font-semibold text-gray-600"><span>Autonomy</span></div>
                            <div class="w-full bg-gray-50 rounded-sm h-8 relative border border-gray-100">
                                <div class="bg-[#fbc02d] h-full rounded-sm flex items-center justify-end pr-4" style="width: 65%">
                                    <span class="text-white text-xs font-bold">65%</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1.5 font-semibold text-gray-600"><span>Psychological Safety</span></div>
                            <div class="w-full bg-gray-50 rounded-sm h-8 relative border border-gray-100">
                                <div class="bg-[#f4511e] h-full rounded-sm flex items-center justify-end pr-4" style="width: 55%">
                                    <span class="text-white text-xs font-bold">55%</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1.5 font-semibold text-gray-600"><span>Fairness</span></div>
                            <div class="w-full bg-gray-50 rounded-sm h-8 relative border border-gray-100">
                                <div class="bg-[#2e7d32] h-full rounded-sm flex items-center justify-end pr-4" style="width: 70%">
                                    <span class="text-white text-xs font-bold">70%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center">
                <h3 class="text-md font-bold text-gray-600 mb-8 uppercase tracking-wide">Engagement Profile</h3>
                <div class="w-full max-w-[420px] aspect-square">
                    <canvas id="radarChart"></canvas>
                </div>
            </div>
        </div>

        <div class="p-8 md:p-10 grid grid-cols-1 md:grid-cols-2 gap-8 bg-[#fdfefd] border-t border-gray-100">

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-gray-400 mb-5 border-b border-gray-100 pb-2 inline-block">Key Insight</h4>
                <div class="space-y-4">
                    <p class="text-lg font-semibold text-[#1e5a4d]">Engagement is being reduced primarily by low Psychological Safety and Autonomy.</p>
                    <p class="text-gray-500 leading-relaxed text-md">Employees may feel unable to speak openly or lack control in their roles.</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-gray-400 mb-5 border-b border-gray-100 pb-2 inline-block">Recommended Actions</h4>
                <ul class="space-y-4">
                    <li class="flex items-center gap-4 text-[#2d4a43] font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#388e3c] shrink-0"></span>
                        <span>Improve manager communication</span>
                    </li>
                    <li class="flex items-center gap-4 text-[#2d4a43] font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#388e3c] shrink-0"></span>
                        <span>Introduce regular feedback channels</span>
                    </li>
                    <li class="flex items-center gap-4 text-[#2d4a43] font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#388e3c] shrink-0"></span>
                        <span>Review workload and decision-making</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
    </div>

<script>
    // ১. Gauge Needle Plugin: ছবির মতো পারফেক্ট নিডল ডিজাইন
    const gaugeNeedle = {
        id: 'gaugeNeedle',
        afterDatasetsDraw(chart) {
            const { ctx } = chart;
            ctx.save();
            const xCenter = chart.getDatasetMeta(0).data[0].x;
            const yCenter = chart.getDatasetMeta(0).data[0].y;
            const outerRadius = chart.getDatasetMeta(0).data[0].outerRadius;
            const scoreElement = document.getElementById('engagement_score_text');
            const dataValue = parseFloat(scoreElement.getAttribute('data-value')) || 0;
            const angle = Math.PI + (Math.PI * (dataValue / 100));

            ctx.translate(xCenter, yCenter);
            ctx.rotate(angle);

            // নিডল লাইন
            ctx.beginPath();
            ctx.moveTo(0, -1.5);
            ctx.lineTo(outerRadius + 10, 0);
            ctx.lineTo(0, 1.5);
            ctx.fillStyle = '#2d4a43';
            ctx.fill();

            // নিডল বেস সার্কেল (সাদা বর্ডারসহ)
            ctx.beginPath();
            ctx.arc(0, 0, 6, 0, Math.PI * 2);
            ctx.fillStyle = '#2d4a43';
            ctx.fill();
            ctx.strokeStyle = 'white';
            ctx.lineWidth = 2;
            ctx.stroke();

            ctx.restore();
        }
    };

    // ২. Gauge Chart (ছবির মতো কালার প্যালেট)
    const ctxGauge = document.getElementById('gaugeChart').getContext('2d');
    new Chart(ctxGauge, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [25, 25, 25, 25],
                backgroundColor: ['#388e3c', '#8bc34a', '#ffc107', '#f4511e'],
                borderWidth: 0,
                circumference: 180,
                rotation: 270,
                cutout: '82%'
            }]
        },
        options: {
            aspectRatio: 1.8,
            layout: { padding: 15 },
            plugins: { legend: { display: false }, tooltip: { enabled: false } }
        },
        plugins: [gaugeNeedle]
    });

    // ৩. Radar Chart (ছবির মতো ৫টি পয়েন্ট এবং শার্প লুক)
    const ctxRadar = document.getElementById('radarChart').getContext('2d');
    new Chart(ctxRadar, {
        type: 'radar',
        data: {
            labels: ['Meaning', 'Autonomy', 'Psychological Safety', '', 'Fairness'],
            datasets: [{
                data: [80, 65, 50, 40, 70], // ছবির গ্রাফ অনুযায়ী ভ্যালু
                backgroundColor: 'rgba(56, 142, 60, 0.65)',
                borderColor: '#1e5a4d',
                borderWidth: 1.5,
                pointBackgroundColor: '#1e5a4d',
                pointBorderColor: '#fff',
                pointRadius: 4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    startAngle: 0,
                    grid: { circular: false, color: '#e5e7eb' },
                    angleLines: { color: '#e5e7eb' },
                    ticks: { display: false, stepSize: 20 },
                    suggestedMin: 0,
                    suggestedMax: 100,
                    pointLabels: {
                        display: true,
                        centerPointLabels: true,
                        font: { size: 12, weight: '600', family: 'Inter' },
                        color: '#4b5563',
                        padding: 15
                    }
                }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>
