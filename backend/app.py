from flask import Flask, request, jsonify, send_from_directory
from flask_cors import CORS
from flask_swagger_ui import get_swaggerui_blueprint
import sqlite3
import os
import hashlib
import base64
import json
import hmac
import time

app = Flask(__name__)
CORS(app, resources={r"/*": {
    "origins": "*",
    "allow_headers": "*",
    "methods": ["GET", "POST", "PUT", "DELETE", "OPTIONS"]
}})

class JWT:
    SECRET_KEY = "TVK_SECRET_KEY_12345!"

    @staticmethod
    def base64url_encode(data: bytes) -> str:
        return base64.urlsafe_b64encode(data).rstrip(b'=').decode('utf-8')

    @staticmethod
    def base64url_decode(data: str) -> bytes:
        padding = '=' * (4 - (len(data) % 4))
        return base64.urlsafe_b64decode(data + padding)

    @classmethod
    def encode(cls, payload: dict) -> str:
        header = {"alg": "HS256", "typ": "JWT"}
        header_b64 = cls.base64url_encode(json.dumps(header).encode('utf-8'))
        payload_b64 = cls.base64url_encode(json.dumps(payload).encode('utf-8'))
        
        signature_input = f"{header_b64}.{payload_b64}".encode('utf-8')
        signature = hmac.new(cls.SECRET_KEY.encode('utf-8'), signature_input, hashlib.sha256).digest()
        signature_b64 = cls.base64url_encode(signature)
        
        return f"{header_b64}.{payload_b64}.{signature_b64}"

    @classmethod
    def decode(cls, token: str) -> dict:
        try:
            parts = token.split('.')
            if len(parts) != 3:
                return None
            
            header_b64, payload_b64, signature_b64 = parts
            
            signature_input = f"{header_b64}.{payload_b64}".encode('utf-8')
            expected_signature = hmac.new(cls.SECRET_KEY.encode('utf-8'), signature_input, hashlib.sha256).digest()
            expected_signature_b64 = cls.base64url_encode(expected_signature)
            
            if not hmac.compare_digest(expected_signature_b64, signature_b64):
                return None
            
            payload = json.loads(cls.base64url_decode(payload_b64).decode('utf-8'))
            if 'exp' in payload and payload['exp'] < time.time():
                return None # Expired
            
            return payload
        except Exception:
            return None

# SQLite Database initialization
conn = sqlite3.connect("tvk.db")
cursor = conn.cursor()

cursor.execute("""
CREATE TABLE IF NOT EXISTS user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    username TEXT,
    password TEXT,
    flag TEXT
)
""")

conn.commit()
conn.close()

def get_db_connection():
    conn = sqlite3.connect("tvk.db")
    conn.row_factory = sqlite3.Row
    return conn

# Swagger UI configuration
SWAGGER_URL = '/swagger'
API_URL = '/static/openapi.yaml'
swaggerui_blueprint = get_swaggerui_blueprint(
    SWAGGER_URL,
    API_URL,
    config={'app_name': "TVK API"}
)
app.register_blueprint(swaggerui_blueprint, url_prefix=SWAGGER_URL)

@app.route('/static/<path:path>')
def send_static(path):
    return send_from_directory('static', path)

@app.route('/')
def home():
    return "Backend Running Successfully (SQLite Mode)"

@app.route('/api/login', methods=['POST'])
def login():
    data = request.get_json() or request.form
    username = data.get('username')
    password = data.get('password')

    if username != 'anonymous' or password != 'anonymous':
        return jsonify({"error": "Invalid credentials! Only 'anonymous' is allowed."}), 401

    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        query = "SELECT * FROM user WHERE username=? AND password=?"
        cursor.execute(query, (username, password))
        user = cursor.fetchone()
        conn.close()

        if user:
            # Generate JWT token
            payload = {
                "id": user['id'],
                "name": user['name'],
                "flag": user['flag'],
                "exp": time.time() + 3600
            }
            token = JWT.encode(payload)
            
            return jsonify({
                "message": "Login successful",
                "token": token,
                "user": {"id": user['id'], "name": user['name'], "flag": user['flag']}
            }), 200
        else:
            return jsonify({"error": "User not found"}), 404
    except Exception as e:
        return jsonify({"error": str(e)}), 500

@app.route('/api/dashboard', methods=['GET'])
def dashboard():
    auth_header = request.headers.get('Authorization')
    if not auth_header or not auth_header.startswith('Bearer '):
        return jsonify({"error": "Access denied. Token missing."}), 401
    
    token = auth_header.split(' ')[1]
    decoded = JWT.decode(token)
    if not decoded:
        return jsonify({"error": "Access denied. Invalid or expired token."}), 403
    
    return jsonify({
        "message": "Access granted",
        "user": {
            "id": decoded['id'],
            "name": decoded['name']
        },
        "flag": decoded['flag']
    }), 200

@app.route('/api/register', methods=['POST'])
def register():
    data = request.get_json() or request.form
    name = data.get('name')
    username = data.get('username')
    password = data.get('password')
    flag = data.get('flag')

    if username != 'anonymous' or password != 'anonymous':
        return jsonify({"error": "Invalid credentials! Only 'anonymous' is allowed."}), 401

    if flag != 'cat10flag07txt06htb':
        return jsonify({"error": "Invalid Flag. Access Denied."}), 403

    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        
        # Clear existing user with same username to prevent 409 conflict
        cursor.execute("DELETE FROM user WHERE username=?", (username,))

        # Insert new user
        query = "INSERT INTO user (name, username, password, flag) VALUES (?, ?, ?, ?)"
        cursor.execute(query, (name, username, password, flag))
        conn.commit()
        conn.close()
        
        return jsonify({"message": "Account created successfully"}), 201
    except Exception as e:
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)
