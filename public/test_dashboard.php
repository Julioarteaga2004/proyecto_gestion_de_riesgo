<!DOCTYPE html>
<html>
<head>
    <title>Test Dashboard API</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial; margin: 20px; }
        .test-btn { padding: 10px 20px; margin: 5px; cursor: pointer; background: #4CAF50; color: white; border: none; border-radius: 4px; }
        .result { 
            margin-top: 20px; 
            padding: 10px; 
            background: #f0f0f0; 
            border-left: 4px solid #4CAF50; 
            font-family: monospace;
            white-space: pre-wrap;
            overflow-x: auto;
        }
        canvas { max-width: 400px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Test Dashboard API Endpoints</h1>
    
    <button class="test-btn" onclick="testTrends()">Test get_trends</button>
    <button class="test-btn" onclick="testStatus()">Test get_reports_by_status</button>
    <button class="test-btn" onclick="testPriority()">Test get_reports_by_priority</button>
    <button class="test-btn" onclick="testRiskType()">Test get_reports_by_risk_type</button>
    <button class="test-btn" onclick="testValidated()">Test get_validated_reports</button>
    <button class="test-btn" onclick="testStats()">Test get_stats</button>
    <button class="test-btn" onclick="loadAllCharts()">Load All Charts</button>
    
    <div id="result" class="result"></div>
    
    <h2>Chart Test Area</h2>
    <canvas id="trendChart" width="400" height="100"></canvas>
    
    <script>
        const resultDiv = document.getElementById('result');
        
        async function apiCall(action, data = {}) {
            try {
                const payload = { action, ...data };
                console.log('Sending:', payload);
                
                const response = await fetch('api/reports.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                const result = await response.json();
                console.log('Response:', result);
                
                resultDiv.textContent = 'Action: ' + action + '\n' + JSON.stringify(result, null, 2);
                return result;
            } catch (error) {
                resultDiv.textContent = 'ERROR: ' + error.message;
                console.error('Error:', error);
                return null;
            }
        }
        
        async function testTrends() {
            const data = await apiCall('get_trends');
            if (data && data.trends) {
                // Try to create a chart
                const ctx = document.getElementById('trendChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.trends.map(t => t.mes),
                        datasets: [{
                            label: 'Reports',
                            data: data.trends.map(t => t.total)
                        }]
                    }
                });
            }
        }
        
        function testStatus() { apiCall('get_reports_by_status'); }
        function testPriority() { apiCall('get_reports_by_priority'); }
        function testRiskType() { apiCall('get_reports_by_risk_type'); }
        function testValidated() { apiCall('get_validated_reports', { date_from: '', date_to: '', limit: 10 }); }
        function testStats() { apiCall('get_stats'); }
        
        async function loadAllCharts() {
            const trends = await apiCall('get_trends');
            const status = await apiCall('get_reports_by_status');
            const priority = await apiCall('get_reports_by_priority');
            const riskType = await apiCall('get_reports_by_risk_type');
            
            resultDiv.textContent = `
Trends: ${trends ? 'OK - ' + trends.trends.length + ' months' : 'FAIL'}
Status: ${status ? 'OK - ' + status.by_status.length + ' statuses' : 'FAIL'}
Priority: ${priority ? 'OK - ' + priority.by_priority.length + ' priorities' : 'FAIL'}
Risk Type: ${riskType ? 'OK - ' + riskType.by_risk_type.length + ' risk types' : 'FAIL'}
            `;
        }
    </script>
</body>
</html>
