from fastapi import FastAPI, HTTPException, Depends, status
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field
from typing import Optional
from datetime import datetime, timedelta, timezone
from jose import JWTError, jwt
from passlib.context import CryptContext

app = FastAPI(title="FastAPI CRUD + JWT", version="1.0.0")

# CORS: izinkan semua origin lokal agar Laravel & HTML bisa mengakses API
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

SECRET_KEY = "e79c3c0a91a1acd42651b7b8f24f74a8b5e487ebe4bc920e70d45c142a2db9fa"
ALGORITHM = "HS256"
ACCESS_TOKEN_EXPIRE_MINUTES = 30

pwd_context = CryptContext(schemes=["bcrypt"], deprecated="auto")
security = HTTPBearer()

# MODEL DATA
class Item(BaseModel):
    name: str = Field(min_length=1)
    category: str = Field(min_length=1)
    price: float = Field(ge=0)
    stock: int = Field(ge=0)
    description: str = ""
    photo: Optional[str] = None

class OrderRequest(BaseModel):
    customer_name: str = Field(min_length=1)
    order_type: str = "Dine In"
    quantity: int = Field(ge=1)
    notes: Optional[str] = ""

class OrderStatusUpdate(BaseModel):
    status: str

class LoginRequest(BaseModel):
    username: str
    password: str

# SIMULASI DATABASE USER
users_db = {
    "kelompok5": {
        "username": "kelompok5",
        # Password: kelompok_5
        "hashed_password": "$2b$12$0LHVjhD7i9iZEO10hCuSDeOfXv78AK3ZZ0u4.wCM1tN0HOgDznyeq",
        "role": "admin",
    }
}

# SIMULASI DATABASE ITEM
items_db = {
    1: {
        "name": "Espresso",
        "category": "Coffee",
        "price": 18000,
        "stock": 40,
        "description": "Kopi hitam pekat",
        "photo": "https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=70",
    },
    2: {
        "name": "Cappuccino",
        "category": "Coffee",
        "price": 22000,
        "stock": 35,
        "description": "Espresso dengan susu",
        "photo": "https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=800&q=70",
    },
    3: {
        "name": "Matcha Latte",
        "category": "Non-Coffee",
        "price": 25000,
        "stock": 4,
        "description": "Matcha dengan susu",
        "photo": "https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=800&q=70",
    },
    4: {
        "name": "Croissant",
        "category": "Snack",
        "price": 20000,
        "stock": 0,
        "description": "Roti mentega",
        "photo": "https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=70",
    },
}

# SIMULASI DATABASE PESANAN
orders_db = []

def verify_password(plain_password: str, hashed_password: str) -> bool:
    try:
        return pwd_context.verify(plain_password, hashed_password)
    except Exception:
        return False

def create_access_token(data: dict, expires_delta: Optional[timedelta] = None):
    to_encode = data.copy()
    expire = datetime.now(timezone.utc) + (expires_delta or timedelta(minutes=ACCESS_TOKEN_EXPIRE_MINUTES))
    to_encode.update({"exp": expire})
    return jwt.encode(to_encode, SECRET_KEY, algorithm=ALGORITHM)

def get_current_user(credentials: HTTPAuthorizationCredentials = Depends(security)):
    credentials_exception = HTTPException(
        status_code=status.HTTP_401_UNAUTHORIZED,
        detail="Token tidak valid atau telah kedaluwarsa.",
        headers={"WWW-Authenticate": "Bearer"},
    )
    try:
        payload = jwt.decode(credentials.credentials, SECRET_KEY, algorithms=[ALGORITHM])
        username = payload.get("sub")
        role = payload.get("role")
        if not username or not role:
            raise credentials_exception
    except JWTError:
        raise credentials_exception

    user = users_db.get(username)
    if user is None:
        raise credentials_exception
    return user

@app.get("/")
async def root():
    return {"message": "FastAPI CRUD API is running", "authentication": "JWT"}

@app.post("/login")
async def login(request: LoginRequest):
    user = users_db.get(request.username)
    if user is None or not verify_password(request.password, user["hashed_password"]):
        raise HTTPException(status_code=401, detail="Username atau password salah")
    access_token = create_access_token({"sub": user["username"], "role": user["role"]})
    return {"access_token": access_token, "token_type": "bearer"}

@app.get("/me")
async def get_me(current_user: dict = Depends(get_current_user)):
    return {"username": current_user["username"], "role": current_user["role"]}

# PUBLIC: Tanpa Depends(get_current_user) agar landing page bisa menampilkan menu & foto
@app.get("/items")
def read_items():
    return [{"item_id": item_id, "item": item} for item_id, item in items_db.items()]

@app.get("/items/{item_id}")
async def read_item(item_id: int):
    if item_id not in items_db:
        raise HTTPException(status_code=404, detail="Item nggak Ada")
    return {"item_id": item_id, "item": items_db[item_id]}

# CREATE - POST (Wajib JWT Admin)
@app.post("/items/{item_id}")
async def create_item(item_id: int, item: Item, current_user: dict = Depends(get_current_user)):
    if item_id in items_db:
        raise HTTPException(status_code=409, detail="Item already exists")
    items_db[item_id] = item.model_dump()
    return {
        "message": f"Item created successfully by {current_user['username']}",
        "item": items_db[item_id],
    }

# UPDATE - PUT (Wajib JWT Admin)
@app.put("/items/{item_id}")
async def update_item(item_id: int, item: Item, current_user: dict = Depends(get_current_user)):
    if item_id not in items_db:
        raise HTTPException(status_code=404, detail="Item not found")
    items_db[item_id] = item.model_dump()
    return {
        "message": f"Item updated successfully by {current_user['username']}",
        "item": items_db[item_id],
    }

# DELETE (Wajib JWT Admin)
@app.delete("/items/{item_id}")
async def delete_item(item_id: int, current_user: dict = Depends(get_current_user)):
    if item_id not in items_db:
        raise HTTPException(status_code=404, detail="Item not found")
    deleted_item = items_db.pop(item_id)
    return {
        "message": f"Item deleted successfully by {current_user['username']}",
        "deleted_item": deleted_item,
    }

# ENDPOINT PEMESANAN DARI LANDING PAGE (Otomatis potong stok)
@app.post("/items/{item_id}/order")
async def create_order(item_id: int, order: OrderRequest):
    if item_id not in items_db:
        raise HTTPException(status_code=404, detail="Menu tidak ditemukan")

    item = items_db[item_id]
    if item["stock"] < order.quantity:
        raise HTTPException(status_code=400, detail=f"Stok tidak mencukupi (tersisa {item['stock']})")

    # Kurangi stok
    item["stock"] -= order.quantity
    total_price = item["price"] * order.quantity

    new_order = {
        "order_id": (orders_db[-1]["order_id"] + 1) if orders_db else 1,
        "item_id": item_id,
        "item_name": item["name"],
        "customer_name": order.customer_name,
        "order_type": order.order_type,
        "quantity": order.quantity,
        "total_price": total_price,
        "notes": order.notes,
        "status": "Menunggu",
        "created_at": datetime.now(timezone.utc).strftime("%Y-%m-%d %H:%M:%S"),
    }
    orders_db.append(new_order)

    return {
        "message": "Pesanan berhasil dikirim!",
        "order": new_order,
        "remaining_stock": item["stock"],
    }

# LIHAT PESANAN DI ADMIN (Wajib JWT)
@app.get("/orders")
async def read_orders(current_user: dict = Depends(get_current_user)):
    return orders_db

# UBAH STATUS PESANAN JADI SELESAI DI ADMIN (Wajib JWT)
@app.patch("/orders/{order_id}")
async def update_order_status(
    order_id: int,
    payload: OrderStatusUpdate,
    current_user: dict = Depends(get_current_user)
):
    for order in orders_db:
        if order["order_id"] == order_id:
            order["status"] = payload.status
            return {"message": f"Status pesanan #{order_id} diubah menjadi {payload.status}", "order": order}
    raise HTTPException(status_code=404, detail="Pesanan tidak ditemukan")

# HAPUS PESANAN DI ADMIN (Wajib JWT)
@app.delete("/orders/{order_id}")
async def delete_order(order_id: int, current_user: dict = Depends(get_current_user)):
    for i, order in enumerate(orders_db):
        if order["order_id"] == order_id:
            orders_db.pop(i)
            return {"message": f"Pesanan #{order_id} berhasil dihapus"}
    raise HTTPException(status_code=404, detail="Pesanan tidak ditemukan")