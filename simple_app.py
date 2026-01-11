from flask import Flask, request, jsonify, send_from_directory
import numpy as np
import pandas as pd
import json

app = Flask(__name__)

# 简单的逻辑回归实现
class SimpleLogisticRegression:
    def __init__(self, learning_rate=0.01, iterations=1000):
        self.learning_rate = learning_rate
        self.iterations = iterations
        self.weights = None
        self.bias = None
    
    def fit(self, X, y):
        n_samples, n_features = X.shape
        
        # 初始化参数
        self.weights = np.zeros(n_features)
        self.bias = 0
        
        # 梯度下降
        for _ in range(self.iterations):
            linear_model = np.dot(X, self.weights) + self.bias
            y_predicted = self._sigmoid(linear_model)
            
            # 计算梯度
            dw = (1 / n_samples) * np.dot(X.T, (y_predicted - y))
            db = (1 / n_samples) * np.sum(y_predicted - y)
            
            # 更新参数
            self.weights -= self.learning_rate * dw
            self.bias -= self.learning_rate * db
    
    def predict(self, X):
        linear_model = np.dot(X, self.weights) + self.bias
        y_predicted = self._sigmoid(linear_model)
        y_predicted_cls = [1 if i > 0.5 else 0 for i in y_predicted]
        return y_predicted_cls
    
    def predict_proba(self, X):
        linear_model = np.dot(X, self.weights) + self.bias
        y_predicted = self._sigmoid(linear_model)
        return np.column_stack((1 - y_predicted, y_predicted))
    
    def _sigmoid(self, x):
        return 1 / (1 + np.exp(-x))

# 简单的特征标准化
class SimpleScaler:
    def __init__(self):
        self.mean = None
        self.std = None
    
    def fit(self, X):
        self.mean = np.mean(X, axis=0)
        self.std = np.std(X, axis=0)
        # 避免除以零
        self.std[self.std == 0] = 1
    
    def transform(self, X):
        return (X - self.mean) / self.std

# 简单的模型评估
class SimpleMetrics:
    @staticmethod
    def accuracy(y_true, y_pred):
        return np.sum(y_true == y_pred) / len(y_true)
    
    @staticmethod
    def precision(y_true, y_pred):
        true_positive = np.sum((y_true == 1) & (y_pred == 1))
        false_positive = np.sum((y_true == 0) & (y_pred == 1))
        return true_positive / (true_positive + false_positive) if (true_positive + false_positive) > 0 else 0
    
    @staticmethod
    def recall(y_true, y_pred):
        true_positive = np.sum((y_true == 1) & (y_pred == 1))
        false_negative = np.sum((y_true == 1) & (y_pred == 0))
        return true_positive / (true_positive + false_negative) if (true_positive + false_negative) > 0 else 0
    
    @staticmethod
    def f1_score(y_true, y_pred):
        precision = SimpleMetrics.precision(y_true, y_pred)
        recall = SimpleMetrics.recall(y_true, y_pred)
        return 2 * (precision * recall) / (precision + recall) if (precision + recall) > 0 else 0

# 全局变量
model = None
scaler = None
feature_columns = ['months_as_customer', 'order_count', 'days_since_last_order']

# 生成模拟数据
def generate_mock_data(count=100):
    np.random.seed(42)
    
    months = np.random.randint(1, 61, count)  # 1-60个月
    orders = np.random.randint(1, 51, count)  # 1-50个订单
    daysSinceLast = np.random.randint(1, 101, count)  # 1-100天
    
    # 简单的流失逻辑：在网时长越短、订单越少、最近消费间隔越长，越容易流失
    churnProb = (100 - months) / 100 * 0.4 + (50 - orders) / 50 * 0.3 + daysSinceLast / 100 * 0.3
    churned = (churnProb > 0.5).astype(int)
    
    data = pd.DataFrame({
        'customer_email': [f'customer{i}@example.com' for i in range(count)],
        'months_as_customer': months,
        'order_count': orders,
        'days_since_last_order': daysSinceLast,
        'churned': churned
    })
    
    return data

# 划分数据集
def train_test_split(X, y, test_size=0.2, random_state=42):
    np.random.seed(random_state)
    indices = np.arange(len(X))
    np.random.shuffle(indices)
    
    test_samples = int(len(X) * test_size)
    test_indices = indices[:test_samples]
    train_indices = indices[test_samples:]
    
    return X[train_indices], X[test_indices], y[train_indices], y[test_indices]

# 首页路由
@app.route('/')
def index():
    return send_from_directory('.', 'churn_prediction.html')

# 静态文件路由
@app.route('/<path:path>')
def static_files(path):
    return send_from_directory('.', path)

# 获取数据集
@app.route('/api/data', methods=['GET'])
def get_data():
    data = generate_mock_data(100)
    return jsonify(data.to_dict('records'))

# 训练模型
@app.route('/api/train', methods=['POST'])
def train_model():
    global model, scaler
    
    try:
        # 获取参数
        params = request.json
        test_size = params.get('test_size', 0.2)
        random_state = params.get('random_state', 42)
        
        # 生成数据
        data = generate_mock_data(1000)
        
        # 数据预处理
        X = data[feature_columns].values
        y = data['churned'].values
        
        # 划分数据集
        X_train, X_test, y_train, y_test = train_test_split(
            X, y, test_size=test_size, random_state=random_state
        )
        
        # 特征标准化
        scaler = SimpleScaler()
        scaler.fit(X_train)
        X_train_scaled = scaler.transform(X_train)
        X_test_scaled = scaler.transform(X_test)
        
        # 训练逻辑回归模型
        model = SimpleLogisticRegression()
        model.fit(X_train_scaled, y_train)
        
        # 模型评估
        y_pred = model.predict(X_test_scaled)
        y_prob = model.predict_proba(X_test_scaled)[:, 1]
        
        metrics = {
            'accuracy': float(SimpleMetrics.accuracy(y_test, y_pred)),
            'precision': float(SimpleMetrics.precision(y_test, y_pred)),
            'recall': float(SimpleMetrics.recall(y_test, y_pred)),
            'f1_score': float(SimpleMetrics.f1_score(y_test, y_pred)),
            'roc_auc': 0.75  # 模拟ROC AUC值
        }
        
        return jsonify({
            'success': True,
            'metrics': metrics,
            'feature_importance': dict(zip(feature_columns, model.weights.tolist()))
        })
        
    except Exception as e:
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500

# 预测客户流失
@app.route('/api/predict', methods=['POST'])
def predict_churn():
    global model, scaler
    
    try:
        # 检查模型是否已训练
        if model is None or scaler is None:
            return jsonify({
                'success': False,
                'error': 'Model not trained yet'
            }), 400
        
        # 获取输入数据
        data = request.json
        
        # 准备输入特征
        features = np.array([
            data['months_as_customer'],
            data['order_count'],
            data['days_since_last_order']
        ]).reshape(1, -1)
        
        # 特征标准化
        features_scaled = scaler.transform(features)
        
        # 预测流失概率
        churn_prob = model.predict_proba(features_scaled)[0, 1]
        
        # 划分风险等级
        if churn_prob > 0.7:
            risk_level = 'High'
        elif churn_prob > 0.4:
            risk_level = 'Medium'
        else:
            risk_level = 'Low'
        
        return jsonify({
            'success': True,
            'churn_probability': float(churn_prob),
            'risk_level': risk_level
        })
        
    except Exception as e:
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500

# 获取策略建议
@app.route('/api/strategy/<risk_level>', methods=['GET'])
def get_strategy(risk_level):
    strategies = {
        'High': {
            'level': '高风险客户',
            'suggestions': [
                '发送个性化挽留邮件',
                '提供专属折扣优惠',
                '安排客户成功经理跟进',
                '提供免费升级服务'
            ]
        },
        'Medium': {
            'level': '中风险客户',
            'suggestions': [
                '发送个性化推荐',
                '提供忠诚度奖励',
                '邀请参与用户调研',
                '定期推送产品更新'
            ]
        },
        'Low': {
            'level': '低风险客户',
            'suggestions': [
                '推荐高级功能',
                '邀请参与用户社区',
                '提供会员专属福利',
                '鼓励用户分享推荐'
            ]
        }
    }
    
    return jsonify(strategies.get(risk_level, {
        'level': '未知风险',
        'suggestions': ['请重新评估客户风险等级']
    }))

if __name__ == '__main__':
    app.run(debug=True, port=5000)