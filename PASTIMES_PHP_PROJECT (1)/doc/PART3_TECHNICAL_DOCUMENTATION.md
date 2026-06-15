# PASTIMES - TECHNICAL DOCUMENTATION (PART 3)

**Project:** Pastimes Vintage Clothing Marketplace  
**Documentation Type:** Technical Reference  
**Version:** 1.0  
**Date:** May 3, 2025  

---

## TABLE OF CONTENTS

1. [System Requirements](#system-requirements)
2. [Installation Guide](#installation-guide)
3. [Configuration](#configuration)
4. [Database Schema](#database-schema)
5. [API Reference](#api-reference)
6. [Frontend Architecture](#frontend-architecture)
7. [Backend Architecture](#backend-architecture)
8. [Security](#security)
9. [Deployment](#deployment)
10. [Maintenance](#maintenance)

---

## 1. SYSTEM REQUIREMENTS

### Hardware Requirements

#### Minimum
- **CPU:** 2 cores
- **RAM:** 4GB
- **Storage:** 10GB SSD
- **Network:** Broadband internet connection

#### Recommended
- **CPU:** 4+ cores
- **RAM:** 8GB+
- **Storage:** 20GB+ SSD
- **Network:** High-speed internet

### Software Requirements

#### Development Environment
- **Operating System:** Linux (Ubuntu 20.04+), macOS 11+, or Windows 10+
- **Node.js:** v16.x or higher
- **Python:** 3.11.x
- **MongoDB:** 7.0.x
- **Yarn:** 1.22.x or higher
- **Git:** 2.x

#### Browser Support
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

---

## 2. INSTALLATION GUIDE

### Prerequisites Installation

#### Install Node.js and Yarn
```bash
# Install Node.js (using nvm)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash
nvm install 16
nvm use 16

# Install Yarn
npm install -g yarn
```

#### Install Python 3.11
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install python3.11 python3.11-venv python3-pip

# macOS (using Homebrew)
brew install python@3.11
```

#### Install MongoDB
```bash
# Ubuntu
wget -qO - https://www.mongodb.org/static/pgp/server-7.0.asc | sudo apt-key add -
echo "deb [ arch=amd64,arm64 ] https://repo.mongodb.org/apt/ubuntu focal/mongodb-org/7.0 multiverse" | sudo tee /etc/apt/sources.list.d/mongodb-org-7.0.list
sudo apt update
sudo apt install -y mongodb-org

# Start MongoDB
sudo systemctl start mongod
sudo systemctl enable mongod

# macOS
brew tap mongodb/brew
brew install mongodb-community@7.0
brew services start mongodb-community@7.0
```

### Project Installation

#### Clone Repository
```bash
# Clone the project (if using version control)
git clone <repository-url>
cd pastimes-marketplace
```

#### Backend Setup
```bash
# Navigate to backend
cd backend

# Create virtual environment
python3.11 -m venv venv
source venv/bin/activate  # On Windows: venv\Scripts\activate

# Install dependencies
pip install --upgrade pip
pip install -r requirements.txt

# Create .env file
cat > .env << 'EOF'
MONGO_URL="mongodb://localhost:27017"
DB_NAME="pastimes_db"
CORS_ORIGINS="http://localhost:3000,http://localhost:3001"
SECRET_KEY="your-secret-key-here-change-this"
EOF

# Generate secure secret key
python -c "import secrets; print(secrets.token_hex(32))" >> .env.tmp
echo "SECRET_KEY=\"$(cat .env.tmp)\"" >> .env
rm .env.tmp
```

#### Frontend Setup
```bash
# Navigate to frontend
cd ../frontend

# Install dependencies
yarn install

# Create .env file
cat > .env << 'EOF'
REACT_APP_BACKEND_URL=http://localhost:8001
WDS_SOCKET_PORT=3000
ENABLE_HEALTH_CHECK=false
EOF
```

### Running the Application

#### Start Backend
```bash
cd backend
source venv/bin/activate
uvicorn server:app --host 0.0.0.0 --port 8001 --reload

# Server will start at http://localhost:8001
# API docs available at http://localhost:8001/docs
```

#### Start Frontend
```bash
cd frontend
yarn start

# Application will start at http://localhost:3000
```

---

## 3. CONFIGURATION

### Environment Variables

#### Backend (.env)
```ini
# Database Configuration
MONGO_URL="mongodb://localhost:27017"
DB_NAME="pastimes_db"

# CORS Configuration
CORS_ORIGINS="http://localhost:3000"

# Security
SECRET_KEY="your-64-character-hex-string"

# Optional: Server Configuration
HOST="0.0.0.0"
PORT=8001
RELOAD=true
```

#### Frontend (.env)
```ini
# Backend API URL
REACT_APP_BACKEND_URL=http://localhost:8001

# WebSocket Configuration
WDS_SOCKET_PORT=3000

# Features
ENABLE_HEALTH_CHECK=false

# Optional: Development
REACT_APP_ENV=development
```

### Configuration Options

#### MongoDB Connection String Formats
```javascript
// Local MongoDB
MONGO_URL="mongodb://localhost:27017"

// MongoDB with authentication
MONGO_URL="mongodb://username:password@localhost:27017/pastimes_db"

// MongoDB Atlas (cloud)
MONGO_URL="mongodb+srv://username:password@cluster.mongodb.net/pastimes_db"

// Replica Set
MONGO_URL="mongodb://host1:27017,host2:27017,host3:27017/pastimes_db?replicaSet=rs0"
```

#### CORS Configuration
```python
# Single origin
CORS_ORIGINS="http://localhost:3000"

# Multiple origins (comma-separated)
CORS_ORIGINS="http://localhost:3000,https://pastimes.com,https://www.pastimes.com"

# All origins (development only)
CORS_ORIGINS="*"
```

---

## 4. DATABASE SCHEMA

### Collections Overview

The Pastimes database (`pastimes_db`) consists of three main collections:

1. **users** - User accounts and authentication
2. **clothes** - Clothing items for sale
3. **orders** - Purchase orders and transactions

### Detailed Schema

#### users Collection

```javascript
{
  // Primary Key
  "userID": NumberInt(1),
  
  // User Information
  "username": "johnseller",
  "email": "john@example.com",
  "passwordHash": "$2b$12$...",  // Bcrypt hash
  
  // Account Status
  "status": NumberInt(0),  // 0 = inactive, 1 = active
  "role": "seller",        // enum: buyer, seller, admin
  
  // Timestamps
  "dateRegistered": ISODate("2025-05-03T12:00:00Z")
}
```

**Indexes:**
```javascript
// Unique index on email
db.users.createIndex({ "email": 1 }, { unique: true })

// Index on userID (primary key)
db.users.createIndex({ "userID": 1 }, { unique: true })
```

**Field Constraints:**
- `userID`: Auto-increment, positive integer
- `username`: Max 50 characters, required
- `email`: Max 100 characters, valid email format, unique, required
- `passwordHash`: Max 255 characters, required
- `status`: Integer (0 or 1), default 0
- `role`: Enum ('buyer', 'seller', 'admin'), required
- `dateRegistered`: ISO 8601 datetime, required

#### clothes Collection

```javascript
{
  // Primary Key
  "clothesID": NumberInt(1),
  
  // Foreign Key
  "userID": NumberInt(1),  // References users.userID
  
  // Item Information
  "title": "Vintage Levi's 501 Jeans",
  "brand": "Levi's",
  "size": "32x34",
  "condition": "Good",  // enum: Like New, Good, Fair
  "price": NumberDecimal("75.50"),
  "imagePath": "data:image/jpeg;base64,...",
  "description": "Classic vintage Levi's...",
  
  // Timestamps and Status
  "dateListed": ISODate("2025-05-03T12:00:00Z"),
  "soldStatus": NumberInt(0)  // 0 = available, 1 = sold
}
```

**Indexes:**
```javascript
// Primary key
db.clothes.createIndex({ "clothesID": 1 }, { unique: true })

// Foreign key and query optimization
db.clothes.createIndex({ "userID": 1 })

// Shop query optimization
db.clothes.createIndex({ "soldStatus": 1, "dateListed": -1 })

// Search optimization
db.clothes.createIndex({ "title": "text", "brand": "text" })
```

**Field Constraints:**
- `clothesID`: Auto-increment, positive integer
- `userID`: Positive integer, references users, required
- `title`: Max 100 characters, required
- `brand`: Max 50 characters, required
- `size`: Max 10 characters, required
- `condition`: Enum ('Like New', 'Good', 'Fair'), required
- `price`: Decimal (10,2), positive, required
- `imagePath`: Max 255 characters or base64 string, optional
- `description`: Text, optional
- `dateListed`: ISO 8601 datetime, required
- `soldStatus`: Integer (0 or 1), default 0

#### orders Collection

```javascript
{
  // Primary Key
  "orderID": NumberInt(1),
  
  // Foreign Keys
  "buyerID": NumberInt(2),    // References users.userID
  "clothesID": NumberInt(1),  // References clothes.clothesID
  
  // Order Information
  "orderDate": ISODate("2025-05-03T14:30:00Z"),
  "deliveryAddress": "123 Main St, New York, NY 10001",
  "status": "pending"  // enum: pending, shipped, received
}
```

**Indexes:**
```javascript
// Primary key
db.orders.createIndex({ "orderID": 1 }, { unique: true })

// Foreign keys
db.orders.createIndex({ "buyerID": 1 })
db.orders.createIndex({ "clothesID": 1 })

// Query optimization
db.orders.createIndex({ "buyerID": 1, "orderDate": -1 })
db.orders.createIndex({ "status": 1 })
```

**Field Constraints:**
- `orderID`: Auto-increment, positive integer
- `buyerID`: Positive integer, references users, required
- `clothesID`: Positive integer, references clothes, required
- `orderDate`: ISO 8601 datetime, required
- `deliveryAddress`: Text, required
- `status`: Enum ('pending', 'shipped', 'received'), default 'pending'

### Database Queries

#### Common Queries

```javascript
// Find available items for shop
db.clothes.find(
  { soldStatus: 0 },
  { _id: 0 }
).sort({ dateListed: -1 })

// Find user's listings
db.clothes.find(
  { userID: 1 },
  { _id: 0 }
).sort({ dateListed: -1 })

// Find seller's orders
db.orders.aggregate([
  {
    $lookup: {
      from: "clothes",
      localField: "clothesID",
      foreignField: "clothesID",
      as: "item"
    }
  },
  {
    $match: { "item.userID": 1 }
  }
])

// Search items by title/brand
db.clothes.find(
  {
    $or: [
      { title: { $regex: "nike", $options: "i" } },
      { brand: { $regex: "nike", $options: "i" } }
    ],
    soldStatus: 0
  }
)
```

---

## 5. API REFERENCE

### Base URL
```
Development: http://localhost:8001/api
Production: https://api.pastimes.com/api
```

### Authentication

All authenticated endpoints require a JWT token:

```http
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

### Endpoints

#### Authentication

##### POST /api/auth/register
Register a new user account.

**Request Body:**
```json
{
  "username": "string (required, max 50)",
  "email": "string (required, valid email)",
  "password": "string (required, min 6)",
  "role": "string (required, enum: buyer|seller|admin)"
}
```

**Success Response (200):**
```json
{
  "token": "jwt_token_string",
  "user": {
    "userID": 1,
    "username": "johndoe",
    "email": "john@example.com",
    "role": "seller",
    "status": 0,
    "dateRegistered": "2025-05-03T12:00:00Z"
  }
}
```

**Error Responses:**
- `400`: Email already registered
- `422`: Validation error (invalid email, weak password, etc.)

##### POST /api/auth/login
Authenticate and receive JWT token.

**Request Body:**
```json
{
  "email": "string (required)",
  "password": "string (required)"
}
```

**Success Response (200):**
```json
{
  "token": "jwt_token_string",
  "user": { /* same as register */ }
}
```

**Error Responses:**
- `401`: Invalid email or password
- `422`: Validation error

#### Clothes

##### GET /api/clothes
Get all available clothing items (public endpoint).

**Query Parameters:**
- None

**Success Response (200):**
```json
[
  {
    "clothesID": 1,
    "userID": 1,
    "title": "Vintage Levi's 501 Jeans",
    "brand": "Levi's",
    "size": "32x34",
    "condition": "Good",
    "price": 75.50,
    "imagePath": "data:image/jpeg;base64,...",
    "description": "Classic vintage...",
    "dateListed": "2025-05-03T12:00:00Z",
    "soldStatus": 0
  }
]
```

##### GET /api/clothes/my-listings
Get current user's listed items (authenticated).

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200):**
```json
[/* array of clothes objects */]
```

**Error Responses:**
- `401`: Unauthorized (invalid/missing token)

##### GET /api/clothes/{clothesID}
Get specific clothing item details.

**Path Parameters:**
- `clothesID`: integer

**Success Response (200):**
```json
{/* single clothes object */}
```

**Error Responses:**
- `404`: Item not found

##### GET /api/clothes/{clothesID}/seller
Get seller information for a specific item.

**Path Parameters:**
- `clothesID`: integer

**Success Response (200):**
```json
{
  "userID": 1,
  "username": "johnseller",
  "email": "john@example.com",
  "role": "seller",
  "dateRegistered": "2025-05-03T12:00:00Z"
}
```

**Error Responses:**
- `404`: Item not found

##### POST /api/clothes
Create new clothing listing (authenticated, seller only).

**Headers:**
```http
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "title": "string (required, max 100)",
  "brand": "string (required, max 50)",
  "size": "string (required, max 10)",
  "condition": "string (required, enum: Like New|Good|Fair)",
  "price": "number (required, positive)",
  "imagePath": "string (optional)",
  "description": "string (optional)"
}
```

**Success Response (200):**
```json
{/* created clothes object with clothesID */}
```

**Error Responses:**
- `401`: Unauthorized
- `403`: Forbidden (not a seller)
- `422`: Validation error

##### DELETE /api/clothes/{clothesID}
Delete clothing item (authenticated, owner only).

**Headers:**
```http
Authorization: Bearer {token}
```

**Path Parameters:**
- `clothesID`: integer

**Success Response (200):**
```json
{
  "message": "Item deleted successfully"
}
```

**Error Responses:**
- `401`: Unauthorized
- `403`: Forbidden (not item owner)
- `404`: Item not found

#### Orders

##### POST /api/orders
Create new order (authenticated, buyer only).

**Headers:**
```http
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "clothesID": "integer (required)",
  "deliveryAddress": "string (required)"
}
```

**Success Response (200):**
```json
{
  "orderID": 1,
  "buyerID": 2,
  "clothesID": 1,
  "orderDate": "2025-05-03T14:30:00Z",
  "deliveryAddress": "123 Main St...",
  "status": "pending"
}
```

**Error Responses:**
- `400`: Item already sold, or trying to buy own item
- `401`: Unauthorized
- `404`: Item not found
- `422`: Validation error

##### GET /api/orders/seller
Get orders for seller's items (authenticated, seller only).

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200):**
```json
[
  {
    "orderID": 1,
    "buyerID": 2,
    "clothesID": 1,
    "orderDate": "2025-05-03T14:30:00Z",
    "deliveryAddress": "123 Main St...",
    "status": "pending",
    "itemTitle": "Vintage Levi's 501 Jeans",
    "price": 75.50,
    "buyerName": "janedoe"
  }
]
```

**Error Responses:**
- `401`: Unauthorized
- `403`: Forbidden (not a seller)

### Rate Limiting

Currently no rate limiting implemented. Recommended for production:

```python
from slowapi import Limiter, _rate_limit_exceeded_handler
from slowapi.util import get_remote_address

limiter = Limiter(key_func=get_remote_address)
app.state.limiter = limiter

# Example: 100 requests per minute
@limiter.limit("100/minute")
@api_router.get("/clothes")
async def get_all_clothes():
    # ...
```

---

## 6. FRONTEND ARCHITECTURE

### Technology Stack

- **React 18:** Component-based UI library
- **React Router v6:** Client-side routing
- **Tailwind CSS:** Utility-first styling
- **Shadcn/UI:** Pre-built accessible components
- **Axios:** HTTP client
- **Sonner:** Toast notifications
- **Lucide React:** Icon library

### Project Structure

```
frontend/
├── public/
│   ├── index.html           # HTML template
│   └── favicon.ico          # Favicon
├── src/
│   ├── components/
│   │   ├── ui/              # Shadcn UI components (40+)
│   │   │   ├── button.jsx
│   │   │   ├── card.jsx
│   │   │   ├── input.jsx
│   │   │   └── ...
│   │   ├── Navbar.jsx       # Navigation bar
│   │   └── ProtectedRoute.jsx  # Route guard
│   ├── pages/
│   │   ├── Home.jsx         # Landing page
│   │   ├── Register.jsx     # Registration form
│   │   ├── Login.jsx        # Login form
│   │   ├── Shop.jsx         # Item browsing
│   │   ├── ItemDetail.jsx   # Item details
│   │   ├── SellerDashboard.jsx  # Seller management
│   │   └── UploadItem.jsx   # Item upload
│   ├── lib/
│   │   ├── api.js           # Axios configuration
│   │   ├── auth.js          # Auth utilities
│   │   └── utils.js         # Helper functions
│   ├── App.js               # Root component
│   ├── App.css              # Global styles
│   ├── index.js             # Entry point
│   └── index.css            # Tailwind + custom CSS
├── package.json             # Dependencies
├── tailwind.config.js       # Tailwind configuration
├── jsconfig.json            # Path aliases
└── .env                     # Environment variables
```

### Component Architecture

#### Component Hierarchy

```
App
├── BrowserRouter
│   ├── Navbar (on all pages)
│   └── Routes
│       ├── Home
│       ├── Register
│       ├── Login
│       ├── Shop
│       ├── ItemDetail
│       ├── ProtectedRoute (Seller)
│       │   ├── SellerDashboard
│       │   └── UploadItem
│       └── ProtectedRoute (Buyer)
└── Toaster (global notifications)
```

#### State Management

The application uses **React Hooks** for state management:

- **useState:** Component-level state
- **useEffect:** Side effects and API calls
- **useNavigate:** Programmatic navigation
- **useParams:** URL parameters

**Authentication State:**
- Stored in `localStorage`
- Keys: `token`, `user`
- Managed by `lib/auth.js` utilities

**Example:**
```javascript
import { isAuthenticated, getUser, logout } from '@/lib/auth';

const MyComponent = () => {
  const authenticated = isAuthenticated();
  const user = getUser();
  
  if (!authenticated) {
    return <Redirect to="/login" />;
  }
  
  return <div>Welcome, {user.username}!</div>;
};
```

### Styling System

#### Design Tokens (index.css)

```css
:root {
  /* Colors */
  --primary: 150 35% 45%;        /* Sage green */
  --secondary: 150 20% 92%;       /* Light sage */
  --accent: 35 45% 88%;           /* Warm earth */
  
  /* Shadows */
  --shadow-elegant: 0 10px 30px -10px hsl(150 35% 45% / 0.2);
  
  /* Transitions */
  --transition-smooth: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
```

#### Utility Classes

```javascript
// Always use semantic tokens
<div className="bg-primary text-primary-foreground" />
<div className="bg-secondary text-secondary-foreground" />
<div className="bg-accent text-accent-foreground" />

// Never use direct colors
<div className="bg-green-500" />  // ❌ Wrong
<div className="bg-primary" />    // ✅ Correct
```

### API Integration

#### Axios Instance (lib/api.js)

```javascript
import axios from 'axios';
import { getToken } from './auth';

const API_BASE = `${process.env.REACT_APP_BACKEND_URL}/api`;

const api = axios.create({
  baseURL: API_BASE,
  headers: { 'Content-Type': 'application/json' },
});

// Auto-attach JWT token
api.interceptors.request.use((config) => {
  const token = getToken();
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
```

#### Usage Example

```javascript
import api from '@/lib/api';
import { toast } from 'sonner';

const fetchItems = async () => {
  try {
    const response = await api.get('/clothes');
    setClothes(response.data);
  } catch (error) {
    toast.error('Failed to load items');
  }
};
```

### Routing

#### Route Configuration (App.js)

```javascript
<Routes>
  {/* Public routes */}
  <Route path="/" element={<Home />} />
  <Route path="/register" element={<Register />} />
  <Route path="/login" element={<Login />} />
  <Route path="/shop" element={<Shop />} />
  <Route path="/item/:id" element={<ItemDetail />} />
  
  {/* Protected seller routes */}
  <Route
    path="/seller/dashboard"
    element={
      <ProtectedRoute requiredRole="seller">
        <SellerDashboard />
      </ProtectedRoute>
    }
  />
  <Route
    path="/seller/upload"
    element={
      <ProtectedRoute requiredRole="seller">
        <UploadItem />
      </ProtectedRoute>
    }
  />
</Routes>
```

#### Protected Route Component

```javascript
export const ProtectedRoute = ({ children, requiredRole }) => {
  const authenticated = isAuthenticated();
  const user = getUser();

  if (!authenticated) {
    return <Navigate to="/login" replace />;
  }

  if (requiredRole && user?.role !== requiredRole) {
    return <Navigate to="/" replace />;
  }

  return children;
};
```

---

## 7. BACKEND ARCHITECTURE

### Technology Stack

- **FastAPI:** Modern Python web framework
- **Motor:** Async MongoDB driver
- **Pydantic v2:** Data validation
- **Passlib:** Password hashing
- **python-jose:** JWT implementation
- **Uvicorn:** ASGI server

### Project Structure

```
backend/
├── server.py              # Main application file
├── .env                   # Environment variables
├── requirements.txt       # Python dependencies
└── venv/                  # Virtual environment
```

### Application Architecture

#### FastAPI Application Setup

```python
from fastapi import FastAPI, APIRouter
from fastapi.middleware.cors import CORSMiddleware

# Create main app
app = FastAPI(title="Pastimes API")

# Create API router with /api prefix
api_router = APIRouter(prefix="/api")

# Add routes to router
@api_router.get("/clothes")
async def get_clothes():
    # ...

# Include router in app
app.include_router(api_router)

# Add CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_credentials=True,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)
```

### Database Connection

#### Motor AsyncIO Client

```python
from motor.motor_asyncio import AsyncIOMotorClient
import os

mongo_url = os.environ['MONGO_URL']
client = AsyncIOMotorClient(mongo_url)
db = client[os.environ['DB_NAME']]

# Shutdown handler
@app.on_event("shutdown")
async def shutdown_db_client():
    client.close()
```

#### Database Operations

```python
# Insert document
await db.users.insert_one(user_doc)

# Find one document
user = await db.users.find_one({"email": email})

# Find multiple documents
cursor = db.clothes.find({"soldStatus": 0})
clothes = await cursor.to_list(1000)

# Update document
await db.clothes.update_one(
    {"clothesID": id},
    {"$set": {"soldStatus": 1}}
)

# Delete document
await db.clothes.delete_one({"clothesID": id})
```

### Authentication System

#### Password Hashing

```python
from passlib.context import CryptContext

pwd_context = CryptContext(schemes=["bcrypt"], deprecated="auto")

def hash_password(password: str) -> str:
    return pwd_context.hash(password)

def verify_password(plain: str, hashed: str) -> bool:
    return pwd_context.verify(plain, hashed)
```

#### JWT Token Creation

```python
import jwt
from datetime import datetime, timezone, timedelta

SECRET_KEY = os.environ.get('SECRET_KEY')
ALGORITHM = "HS256"
ACCESS_TOKEN_EXPIRE_MINUTES = 60 * 24 * 7  # 7 days

def create_access_token(data: dict) -> str:
    to_encode = data.copy()
    expire = datetime.now(timezone.utc) + \
             timedelta(minutes=ACCESS_TOKEN_EXPIRE_MINUTES)
    to_encode.update({"exp": expire})
    return jwt.encode(to_encode, SECRET_KEY, algorithm=ALGORITHM)
```

#### JWT Token Validation

```python
from fastapi import Depends, HTTPException
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
from jwt.exceptions import InvalidTokenError, ExpiredSignatureError

security = HTTPBearer()

async def get_current_user(
    credentials: HTTPAuthorizationCredentials = Depends(security)
):
    try:
        token = credentials.credentials
        payload = jwt.decode(token, SECRET_KEY, algorithms=[ALGORITHM])
        user_id_str: str = payload.get("sub")
        
        if user_id_str is None:
            raise HTTPException(status_code=401, detail="Invalid token")
        
        user_id = int(user_id_str)
        user = await db.users.find_one(
            {"userID": user_id},
            {"_id": 0, "passwordHash": 0}
        )
        
        if user is None:
            raise HTTPException(status_code=401, detail="User not found")
        
        return user
        
    except ExpiredSignatureError:
        raise HTTPException(status_code=401, detail="Token expired")
    except InvalidTokenError:
        raise HTTPException(status_code=401, detail="Invalid token")
```

### Data Validation

#### Pydantic Models

```python
from pydantic import BaseModel, Field, EmailStr

class UserCreate(BaseModel):
    username: str
    email: EmailStr
    password: str
    role: str = Field(pattern="^(buyer|seller|admin)$")

class ClothesCreate(BaseModel):
    title: str
    brand: str
    size: str
    condition: str = Field(pattern="^(Like New|Good|Fair)$")
    price: float = Field(gt=0)
    imagePath: str = ""
    description: str = ""
```

### Auto-Increment IDs

```python
async def get_next_id(collection_name: str, field_name: str) -> int:
    """Get the next auto-increment ID for a collection"""
    result = await db[collection_name].find_one(
        sort=[(field_name, -1)]
    )
    return (result[field_name] + 1) if result else 1

# Usage
user_id = await get_next_id("users", "userID")
```

### Error Handling

```python
from fastapi import HTTPException, status

# 400 Bad Request
raise HTTPException(
    status_code=400,
    detail="Email already registered"
)

# 401 Unauthorized
raise HTTPException(
    status_code=401,
    detail="Invalid credentials"
)

# 403 Forbidden
raise HTTPException(
    status_code=403,
    detail="Only sellers can upload items"
)

# 404 Not Found
raise HTTPException(
    status_code=404,
    detail="Item not found"
)
```

---

## 8. SECURITY

### Authentication Security

#### Password Requirements
- Minimum 6 characters (configurable)
- No maximum length
- Hashed with Bcrypt (cost factor 12)
- Salt automatically generated
- Never stored or transmitted in plain text

#### JWT Security
- **Algorithm:** HS256 (HMAC SHA-256)
- **Secret:** 64-character hex string
- **Expiration:** 7 days
- **Claims:** Minimal (user ID, role)
- **Storage:** Client-side (localStorage)
- **Transmission:** Authorization header only

### Authorization

#### Role-Based Access Control (RBAC)

```python
# Check if user is seller
if current_user["role"] != "seller":
    raise HTTPException(403, "Only sellers can upload")

# Check if user owns resource
item = await db.clothes.find_one({"clothesID": id})
if item["userID"] != current_user["userID"]:
    raise HTTPException(403, "Not authorized")
```

### Data Protection

#### Sensitive Data Handling
- Passwords always hashed before storage
- JWT tokens signed with secret key
- Database excludes `_id` and `passwordHash` from responses
- Environment variables for secrets

#### Input Validation
- Pydantic models validate all input
- Email format validation
- Enum validation for status fields
- Positive number validation for prices
- String length limits enforced

### CORS Configuration

```python
app.add_middleware(
    CORSMiddleware,
    allow_credentials=True,
    allow_origins=os.environ.get('CORS_ORIGINS', '*').split(','),
    allow_methods=["*"],
    allow_headers=["*"],
)
```

**Production:**
```python
CORS_ORIGINS="https://pastimes.com,https://www.pastimes.com"
```

### Security Best Practices

#### Environment Variables
```bash
# Never commit .env to version control
echo ".env" >> .gitignore

# Use strong secret keys
python -c "import secrets; print(secrets.token_hex(32))"

# Rotate keys periodically
# Invalidates all existing JWTs
```

#### Database Security
```javascript
// Enable MongoDB authentication
db.createUser({
  user: "pastimes_app",
  pwd: "strong_password",
  roles: [
    { role: "readWrite", db: "pastimes_db" }
  ]
})

// Update connection string
MONGO_URL="mongodb://pastimes_app:strong_password@localhost:27017/pastimes_db"
```

#### HTTPS Enforcement
```python
# Redirect HTTP to HTTPS (production)
from starlette.middleware.httpsredirect import HTTPSRedirectMiddleware

if os.environ.get('ENV') == 'production':
    app.add_middleware(HTTPSRedirectMiddleware)
```

---

## 9. DEPLOYMENT

### Production Deployment

#### Using Docker

**Dockerfile (Backend):**
```dockerfile
FROM python:3.11-slim

WORKDIR /app

COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY server.py .

EXPOSE 8001

CMD ["uvicorn", "server:app", "--host", "0.0.0.0", "--port", "8001"]
```

**Dockerfile (Frontend):**
```dockerfile
FROM node:16-alpine AS build

WORKDIR /app

COPY package.json yarn.lock ./
RUN yarn install --frozen-lockfile

COPY . .
RUN yarn build

FROM nginx:alpine

COPY --from=build /app/build /usr/share/nginx/html
COPY nginx.conf /etc/nginx/conf.d/default.conf

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
```

**docker-compose.yml:**
```yaml
version: '3.8'

services:
  mongodb:
    image: mongo:7
    environment:
      MONGO_INITDB_ROOT_USERNAME: admin
      MONGO_INITDB_ROOT_PASSWORD: ${MONGO_PASSWORD}
    volumes:
      - mongo-data:/data/db
    ports:
      - "27017:27017"
  
  backend:
    build: ./backend
    environment:
      MONGO_URL: mongodb://admin:${MONGO_PASSWORD}@mongodb:27017
      DB_NAME: pastimes_db
      SECRET_KEY: ${SECRET_KEY}
      CORS_ORIGINS: https://pastimes.com
    depends_on:
      - mongodb
    ports:
      - "8001:8001"
  
  frontend:
    build: ./frontend
    environment:
      REACT_APP_BACKEND_URL: https://api.pastimes.com
    ports:
      - "80:80"
    depends_on:
      - backend

volumes:
  mongo-data:
```

#### Using Traditional Hosting

**Backend (Linux Server):**
```bash
# Install dependencies
sudo apt update
sudo apt install python3.11 python3-pip nginx

# Setup application
cd /var/www/pastimes-backend
python3.11 -m venv venv
source venv/bin/activate
pip install -r requirements.txt

# Create systemd service
sudo nano /etc/systemd/system/pastimes-backend.service
```

**pastimes-backend.service:**
```ini
[Unit]
Description=Pastimes Backend API
After=network.target

[Service]
User=www-data
WorkingDirectory=/var/www/pastimes-backend
Environment="PATH=/var/www/pastimes-backend/venv/bin"
ExecStart=/var/www/pastimes-backend/venv/bin/uvicorn server:app --host 0.0.0.0 --port 8001
Restart=always

[Install]
WantedBy=multi-user.target
```

**Start service:**
```bash
sudo systemctl daemon-reload
sudo systemctl enable pastimes-backend
sudo systemctl start pastimes-backend
```

**Frontend (Static Hosting):**
```bash
# Build for production
cd frontend
yarn build

# Deploy to static hosting
# Option 1: Netlify
netlify deploy --prod --dir=build

# Option 2: Vercel
vercel --prod

# Option 3: Traditional server
sudo cp -r build/* /var/www/html/
```

### Nginx Configuration

**Frontend + API Proxy:**
```nginx
server {
    listen 80;
    server_name pastimes.com www.pastimes.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name pastimes.com www.pastimes.com;
    
    ssl_certificate /etc/letsencrypt/live/pastimes.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/pastimes.com/privkey.pem;
    
    # Frontend
    location / {
        root /var/www/html;
        try_files $uri $uri/ /index.html;
    }
    
    # API Proxy
    location /api {
        proxy_pass http://localhost:8001;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

### Environment Variables (Production)

**Backend:**
```ini
MONGO_URL="mongodb://user:password@prod-server:27017/pastimes_db"
DB_NAME="pastimes_db"
CORS_ORIGINS="https://pastimes.com,https://www.pastimes.com"
SECRET_KEY="64-character-random-hex-string"
ENV="production"
```

**Frontend:**
```ini
REACT_APP_BACKEND_URL=https://api.pastimes.com
REACT_APP_ENV=production
```

### SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Obtain certificate
sudo certbot --nginx -d pastimes.com -d www.pastimes.com

# Auto-renewal (runs twice daily)
sudo systemctl enable certbot.timer
```

### Monitoring & Logging

**Application Logging:**
```python
import logging

logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s',
    handlers=[
        logging.FileHandler('/var/log/pastimes/app.log'),
        logging.StreamHandler()
    ]
)

logger = logging.getLogger(__name__)
logger.info("User registered", extra={"user_id": user_id})
```

**System Monitoring:**
```bash
# Install monitoring tools
sudo apt install htop iotop netdata

# View logs
sudo journalctl -u pastimes-backend -f
sudo tail -f /var/log/nginx/access.log
```

---

## 10. MAINTENANCE

### Database Backups

#### Automated Backup Script

```bash
#!/bin/bash
# /usr/local/bin/pastimes-backup.sh

BACKUP_DIR="/backup/pastimes"
DATE=$(date +"%Y%m%d_%H%M%S")
FILENAME="pastimes_db_${DATE}.gz"

# Create backup
mongodump --uri="mongodb://localhost:27017/pastimes_db" \
  --gzip --archive="${BACKUP_DIR}/${FILENAME}"

# Keep only last 7 days
find ${BACKUP_DIR} -name "pastimes_db_*.gz" -mtime +7 -delete

# Upload to cloud storage (optional)
# aws s3 cp "${BACKUP_DIR}/${FILENAME}" s3://pastimes-backups/

echo "Backup completed: ${FILENAME}"
```

**Cron Job (Daily at 2 AM):**
```bash
crontab -e

# Add line:
0 2 * * * /usr/local/bin/pastimes-backup.sh >> /var/log/pastimes/backup.log 2>&1
```

#### Restore from Backup

```bash
# Restore specific backup
mongorestore --uri="mongodb://localhost:27017" \
  --gzip --archive="/backup/pastimes/pastimes_db_20250503_020000.gz"
```

### Database Maintenance

#### Index Optimization

```javascript
// Check index usage
db.clothes.aggregate([
  { $indexStats: {} }
])

// Rebuild indexes
db.clothes.reIndex()
db.users.reIndex()
db.orders.reIndex()

// Add new indexes
db.clothes.createIndex(
  { title: "text", brand: "text" },
  { name: "search_index" }
)
```

#### Database Compaction

```javascript
// Compact collection (reclaim space)
db.runCommand({ compact: "clothes" })
db.runCommand({ compact: "users" })
db.runCommand({ compact: "orders" })
```

### Application Updates

#### Backend Updates

```bash
# Pull latest code
cd /var/www/pastimes-backend
git pull origin main

# Activate virtual environment
source venv/bin/activate

# Update dependencies
pip install -r requirements.txt --upgrade

# Restart service
sudo systemctl restart pastimes-backend

# Check status
sudo systemctl status pastimes-backend
```

#### Frontend Updates

```bash
# Pull latest code
cd /var/www/pastimes-frontend
git pull origin main

# Install dependencies
yarn install

# Build production bundle
yarn build

# Deploy
sudo cp -r build/* /var/www/html/

# Clear CDN cache (if using)
# aws cloudfront create-invalidation --distribution-id XXX --paths "/*"
```

### Monitoring Checklist

#### Daily Checks
- [ ] Application uptime and response times
- [ ] Database connection status
- [ ] Error logs for critical issues
- [ ] Disk space usage
- [ ] Backup completion status

#### Weekly Checks
- [ ] Review error patterns
- [ ] Check for security updates
- [ ] Monitor user growth trends
- [ ] Review database performance
- [ ] Test backup restoration

#### Monthly Checks
- [ ] Update dependencies
- [ ] Review and optimize database indexes
- [ ] Analyze application performance
- [ ] Review security configurations
- [ ] Update documentation

### Troubleshooting

#### Backend Not Responding

```bash
# Check service status
sudo systemctl status pastimes-backend

# Check logs
sudo journalctl -u pastimes-backend -n 100 --no-pager

# Check if port is listening
sudo netstat -tulpn | grep 8001

# Restart service
sudo systemctl restart pastimes-backend
```

#### Database Connection Issues

```bash
# Check MongoDB status
sudo systemctl status mongod

# Check MongoDB logs
sudo tail -100 /var/log/mongodb/mongod.log

# Test connection
mongo --eval "db.adminCommand('ping')"

# Restart MongoDB
sudo systemctl restart mongod
```

#### High Memory Usage

```bash
# Check memory usage
free -h
ps aux --sort=-%mem | head

# Check MongoDB memory
db.serverStatus().mem

# Set WiredTiger cache limit (MongoDB)
db.adminCommand({
  setParameter: 1,
  wiredTigerEngineRuntimeConfig: "cache_size=2GB"
})
```

---

## APPENDIX

### Dependencies

#### Backend (requirements.txt)
```
fastapi==0.109.0
uvicorn[standard]==0.27.0
motor==3.3.2
pydantic[email]==2.5.3
python-dotenv==1.0.0
passlib[bcrypt]==1.7.4
python-jose[cryptography]==3.3.0
python-multipart==0.0.6
```

#### Frontend (package.json)
```json
{
  "dependencies": {
    "react": "^18.2.0",
    "react-dom": "^18.2.0",
    "react-router-dom": "^6.21.0",
    "axios": "^1.6.2",
    "sonner": "^1.3.1",
    "lucide-react": "^0.309.0",
    "@radix-ui/react-avatar": "^1.0.4",
    "@radix-ui/react-dropdown-menu": "^2.0.6",
    "@radix-ui/react-dialog": "^1.0.5"
  },
  "devDependencies": {
    "tailwindcss": "^3.4.0",
    "autoprefixer": "^10.4.16",
    "postcss": "^8.4.32"
  }
}
```

### Useful Commands

```bash
# Backend
python -m pytest                    # Run tests
black .                             # Format code
flake8 .                            # Lint code
pip list --outdated                 # Check updates

# Frontend
yarn test                           # Run tests
yarn lint                           # Lint code
yarn build                          # Production build
yarn analyze                        # Bundle analysis

# Database
mongosh                             # MongoDB shell
mongodump --db pastimes_db          # Backup
mongorestore --db pastimes_db       # Restore
mongostat                           # Statistics

# System
sudo supervisorctl status           # Check services
sudo systemctl restart all          # Restart all
sudo journalctl -f                  # Follow logs
df -h                               # Disk usage
htop                                # Process monitor
```

---

**Documentation Version:** 1.0  
**Last Updated:** May 3, 2025  
**Status:** Complete and Operational ✅  

**For additional support, please refer to:**
- FastAPI Documentation: https://fastapi.tiangolo.com
- React Documentation: https://react.dev
- MongoDB Documentation: https://docs.mongodb.com
- Tailwind CSS: https://tailwindcss.com

---

*End of Technical Documentation*