// 全局变量
let modelTrained = false;
let customerData = [];

// 页面加载完成后初始化
document.addEventListener('DOMContentLoaded', function() {
    // 加载数据
    loadCustomerData();
    
    // 绑定表单事件
    document.getElementById('train-form').addEventListener('submit', trainModel);
    document.getElementById('predict-form').addEventListener('submit', predictChurn);
    
    // 绑定CSV导出按钮事件
    document.getElementById('export-csv-btn').addEventListener('click', exportToCSV);
});

// 加载客户数据
async function loadCustomerData() {
    try {
        // 从后端API加载数据
        const response = await fetch('/api/data');
        customerData = await response.json();
        
        // 显示数据表格
        displayDataTable(customerData);
        
        // 绘制图表
        drawChurnChart(customerData);
        drawCorrelationChart(customerData);
        
    } catch (error) {
        console.error('Failed to load data:', error);
        // 如果API加载失败，使用模拟数据
        customerData = generateMockData(100);
        displayDataTable(customerData);
        drawChurnChart(customerData);
        drawCorrelationChart(customerData);
    }
}

// 生成模拟数据
function generateMockData(count) {
    const data = [];
    for (let i = 0; i < count; i++) {
        const months = Math.floor(Math.random() * 60) + 1; // 1-60个月
        const orders = Math.floor(Math.random() * 50) + 1; // 1-50个订单
        const daysSinceLast = Math.floor(Math.random() * 100) + 1; // 1-100天
        
        // 简单的流失逻辑：在网时长越短、订单越少、最近消费间隔越长，越容易流失
        const churnProb = (100 - months) / 100 * 0.4 + (50 - orders) / 50 * 0.3 + daysSinceLast / 100 * 0.3;
        const isChurned = churnProb > 0.5 ? 1 : 0;
        
        data.push({
            customer_email: `customer${i}@example.com`,
            months_as_customer: months,
            order_count: orders,
            days_since_last_order: daysSinceLast,
            churned: isChurned
        });
    }
    return data;
}

// 显示数据表格
function displayDataTable(data) {
    const tbody = document.querySelector('#data-table tbody');
    tbody.innerHTML = '';
    
    // 只显示前10行
    const displayData = data.slice(0, 10);
    
    displayData.forEach(customer => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${customer.customer_email}</td>
            <td>${customer.months_as_customer}</td>
            <td>${customer.order_count}</td>
            <td>${customer.days_since_last_order}</td>
            <td>${customer.churned ? 'Yes' : 'No'}</td>
        `;
        tbody.appendChild(row);
    });
}

// 绘制流失比例图表
function drawChurnChart(data) {
    const churned = data.filter(c => c.churned === 1).length;
    const active = data.filter(c => c.churned === 0).length;
    
    const ctx = document.getElementById('churn-chart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Churned', 'Active'],
            datasets: [{
                data: [churned, active],
                backgroundColor: ['#dc3545', '#28a745'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// 绘制特征相关性图表
function drawCorrelationChart(data) {
    const ctx = document.getElementById('correlation-chart').getContext('2d');
    
    // 计算特征相关性
    const months = data.map(d => d.months_as_customer);
    const orders = data.map(d => d.order_count);
    const daysSince = data.map(d => d.days_since_last_order);
    const churned = data.map(d => d.churned);
    
    // 创建散点图矩阵的简化版本
    new Chart(ctx, {
        type: 'scatter',
        data: {
            datasets: [
                {
                    label: 'Months as Customer vs Order Count',
                    data: data.map(d => ({x: d.months_as_customer, y: d.order_count})),
                    backgroundColor: d => d.churned ? '#dc3545' : '#28a745',
                    showLine: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Months as Customer'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Order Count'
                    }
                }
            }
        }
    });
}

// 训练模型
async function trainModel(e) {
    e.preventDefault();
    
    const testSize = parseFloat(document.getElementById('test-size').value);
    const randomState = parseInt(document.getElementById('random-state').value);
    
    // 显示加载状态
    const button = e.target.querySelector('button');
    button.disabled = true;
    button.textContent = 'Training...';
    
    try {
        // 调用后端API训练模型
        const response = await fetch('/api/train', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                test_size: testSize,
                random_state: randomState
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // 显示模型评估指标
            displayMetrics(result.metrics);
            
            // 绘制特征重要性
            drawFeatureImportance(result.feature_importance);
            
            // 标记模型已训练
            modelTrained = true;
            
            alert('模型训练完成！');
        } else {
            throw new Error(result.error || 'Training failed');
        }
        
    } catch (error) {
        console.error('Failed to train model:', error);
        alert('Failed to train model: ' + error.message);
    } finally {
        button.disabled = false;
        button.textContent = 'Train Model';
    }
}

// 显示模型评估指标
function displayMetrics(metrics) {
    const container = document.getElementById('model-metrics');
    container.innerHTML = `
        <div class="alert alert-info">
            <h4>Model Evaluation Metrics</h4>
            <ul>
                <li>Accuracy: ${metrics.accuracy.toFixed(4)}</li>
                <li>Precision: ${metrics.precision.toFixed(4)}</li>
                <li>Recall: ${metrics.recall.toFixed(4)}</li>
                <li>F1 Score: ${metrics.f1_score.toFixed(4)}</li>
                <li>ROC AUC: ${metrics.roc_auc.toFixed(4)}</li>
            </ul>
        </div>
    `;
}

// 绘制特征重要性
function drawFeatureImportance(importances) {
    const ctx = document.getElementById('feature-importance-chart').getContext('2d');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Months as Customer', 'Order Count', 'Days Since Last Order'],
            datasets: [{
                label: 'Feature Importance',
                data: [
                    Math.abs(importances.months_as_customer),
                    Math.abs(importances.order_count),
                    Math.abs(importances.days_since_last_order)
                ],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 99, 132, 0.8)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Absolute Importance Coefficient'
                    }
                }
            }
        }
    });
}

// 预测客户流失
async function predictChurn(e) {
    e.preventDefault();
    
    // 检查模型是否已训练
    if (!modelTrained) {
        alert('Please train the model first!');
        return;
    }
    
    const months = parseFloat(document.getElementById('months-as-customer').value);
    const orders = parseFloat(document.getElementById('order-count').value);
    const daysSinceLast = parseFloat(document.getElementById('days-since-last-order').value);
    
    // 显示加载状态
    const button = e.target.querySelector('button');
    button.disabled = true;
    button.textContent = 'Predicting...';
    
    try {
        // 调用后端API进行预测
        const response = await fetch('/api/predict', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                months_as_customer: months,
                order_count: orders,
                days_since_last_order: daysSinceLast
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            const probability = result.churn_probability;
            const riskLevel = result.risk_level;
            
            // 显示预测结果
            displayPredictionResult(probability, riskLevel);
            
            // 生成CSV文件
            generateCSVResult(probability, riskLevel, months, orders, daysSinceLast);
        } else {
            throw new Error(result.error || 'Prediction failed');
        }
        
    } catch (error) {
        console.error('Prediction failed:', error);
        alert('Prediction failed: ' + error.message);
    } finally {
        button.disabled = false;
        button.textContent = 'Predict Churn Probability';
    }
}

// 显示预测结果
function displayPredictionResult(probability, riskLevel) {
    const resultDiv = document.getElementById('prediction-result');
    const percentage = (probability * 100).toFixed(2);
    
    // 获取策略建议
    const strategy = getStrategySuggestion(riskLevel);
    
    resultDiv.className = `result ${riskLevel.toLowerCase()}`;
    resultDiv.innerHTML = `
        <h3>Prediction Result</h3>
        <p><strong>Churn Probability:</strong> ${percentage}%</p>
        <p><strong>Risk Level:</strong> ${riskLevel}</p>
        <p><strong>Suggestion:</strong> ${strategy}</p>
    `;
    resultDiv.style.display = 'block';
}

// 获取策略建议
function getStrategySuggestion(riskLevel) {
    const suggestions = {
        High: 'This is a high-risk customer. Suggest taking immediate retention measures, such as sending personalized discount emails or arranging customer success manager follow-up.',
        Medium: 'This is a medium-risk customer. Suggest increasing attention, regularly pushing relevant product information and promotional activities to maintain customer engagement.',
        Low: 'This is a low-risk customer. Suggest providing value-added services, encouraging customers to refer new users, and further strengthening customer relationships.'
    };
    return suggestions[riskLevel];
}

// 生成CSV结果文件
function generateCSVResult(probability, riskLevel, months, orders, daysSinceLast) {
    const csvContent = [
        ['customer_email', 'months_as_customer', 'order_count', 'days_since_last_order', 'churn_probability', 'risk_level'],
        ['user@example.com', months, orders, daysSinceLast, probability.toFixed(4), riskLevel]
    ];
    
    const csvString = csvContent.map(row => row.join(',')).join('\n');
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', 'churn_prediction_result.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// 导出完整数据集为CSV
function exportToCSV() {
    // 检查是否有数据
    if (customerData.length === 0) {
        alert('No data available to export!');
        return;
    }
    
    // 构建CSV表头
    const headers = ['Customer Email', 'Months as Customer', 'Order Count', 'Days Since Last Order', 'Churn Status'];
    
    // 构建CSV行数据
    const rows = customerData.map(customer => [
        customer.customer_email,
        customer.months_as_customer,
        customer.order_count,
        customer.days_since_last_order,
        customer.churned ? 'Yes' : 'No'
    ]);
    
    // 组合表头和行数据
    const csvContent = [headers, ...rows];
    
    // 转换为CSV字符串
    const csvString = csvContent.map(row => row.join(',')).join('\n');
    
    // 创建Blob对象并下载
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', 'customer_churn_data.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}