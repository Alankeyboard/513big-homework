from flask import Flask, request, jsonify, send_from_directory
import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score, roc_auc_score
import joblib
import os

app = Flask(__name__)

# 全局变量
model = None
scaler = None
feature_columns = ['months_as_customer', 'order_count', 'days_since_last_order']

# 生成模拟数据
def generate_mock_data(count=100):
    """生成模拟的客户流失数据"""
    np.random.seed(42)
    
    months = np.random.randint(1, 61, count)  # 1-60个月
    orders = np.random.randint(1, 51, count)  # 1-50个订单
    days_since_last = np.random.randint(1, 101, count)  # 1-100天
    
    # 简单的流失逻辑：在网时长越短、订单越少、最近消费间隔越长，越容易流失
    churn_prob = (100 - months) / 100 * 0.4 + (50 - orders) / 50 * 0.3 + days_since_last / 100 * 0.3
    churned = (churn_prob > 0.5).astype(int)
    
    data = pd.DataFrame({
        'customer_email': [f'customer{i}@example.com' for i in range(count)],
        'months_as_customer': months,
        'order_count': orders,
        'days_since_last_order': days_since_last,
        'churned': churned
    })
    
    return data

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
        X = data[feature_columns]
        y = data['churned']
        
        # 划分数据集
        X_train, X_test, y_train, y_test = train_test_split(
            X, y, test_size=test_size, random_state=random_state
        )
        
        # 特征标准化
        scaler = StandardScaler()
        X_train_scaled = scaler.fit_transform(X_train)
        X_test_scaled = scaler.transform(X_test)
        
        # 训练逻辑回归模型
        model = LogisticRegression()
        model.fit(X_train_scaled, y_train)
        
        # 模型评估
        y_pred = model.predict(X_test_scaled)
        y_prob = model.predict_proba(X_test_scaled)[:, 1]
        
        metrics = {
            'accuracy': accuracy_score(y_test, y_pred),
            'precision': precision_score(y_test, y_pred),
            'recall': recall_score(y_test, y_pred),
            'f1_score': f1_score(y_test, y_pred),
            'roc_auc': roc_auc_score(y_test, y_prob)
        }
        
        # 保存模型
        joblib.dump(model, 'churn_model.pkl')
        joblib.dump(scaler, 'scaler.pkl')
        
        return jsonify({
            'success': True,
            'metrics': metrics,
            'feature_importance': dict(zip(feature_columns, model.coef_[0].tolist()))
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
            # 如果没有加载的模型，尝试从文件加载
            if os.path.exists('churn_model.pkl') and os.path.exists('scaler.pkl'):
                model = joblib.load('churn_model.pkl')
                scaler = joblib.load('scaler.pkl')
            else:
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
            'level': 'High Risk Customer',
            'suggestions': [
                'Send personalized retention emails',
                'Provide exclusive discount offers',
                'Arrange customer success manager follow-up',
                'Offer free upgrade services'
            ]
        },
        'Medium': {
            'level': 'Medium Risk Customer',
            'suggestions': [
                'Send personalized recommendations',
                'Provide loyalty rewards',
                'Invite to participate in user research',
                'Regularly push product updates'
            ]
        },
        'Low': {
            'level': 'Low Risk Customer',
            'suggestions': [
                'Recommend advanced features',
                'Invite to join user community',
                'Provide member exclusive benefits',
                'Encourage user sharing and referrals'
            ]
        }
    }
    
    return jsonify(strategies.get(risk_level, {
        'level': 'Unknown Risk',
        'suggestions': ['Please re-evaluate customer risk level']
    }))

if __name__ == '__main__':
    app.run(debug=True, port=5000)