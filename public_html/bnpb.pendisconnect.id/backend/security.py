"""Authentication & authorization: bcrypt hashing, JWT (httpOnly cookies),
principal derivation, permission guards. OIDC-ready: get_current_user is the
single seam where a future BNPB SSO identity provider can be plugged in."""
import os
import bcrypt
import jwt
from datetime import datetime, timezone, timedelta
from bson import ObjectId
from fastapi import Request, HTTPException, Depends

from database import db
from config import perms_for, CLUSTERS

JWT_ALGORITHM = "HS256"
ACCESS_MIN = 30
REFRESH_DAYS = 7


def hash_password(password: str) -> str:
    return bcrypt.hashpw(password.encode("utf-8"), bcrypt.gensalt()).decode("utf-8")


def verify_password(plain: str, hashed: str) -> bool:
    try:
        return bcrypt.checkpw(plain.encode("utf-8"), hashed.encode("utf-8"))
    except Exception:
        return False


def _secret() -> str:
    return os.environ["JWT_SECRET"]


def create_access_token(user_id: str, email: str) -> str:
    payload = {"sub": user_id, "email": email, "type": "access",
               "exp": datetime.now(timezone.utc) + timedelta(minutes=ACCESS_MIN)}
    return jwt.encode(payload, _secret(), algorithm=JWT_ALGORITHM)


def create_refresh_token(user_id: str) -> str:
    payload = {"sub": user_id, "type": "refresh",
               "exp": datetime.now(timezone.utc) + timedelta(days=REFRESH_DAYS)}
    return jwt.encode(payload, _secret(), algorithm=JWT_ALGORITHM)


def set_auth_cookies(response, access: str, refresh: str):
    response.set_cookie("access_token", access, httponly=True, secure=True,
                        samesite="none", max_age=ACCESS_MIN * 60, path="/")
    response.set_cookie("refresh_token", refresh, httponly=True, secure=True,
                        samesite="none", max_age=REFRESH_DAYS * 86400, path="/")


def clear_auth_cookies(response):
    response.delete_cookie("access_token", path="/")
    response.delete_cookie("refresh_token", path="/")


def build_principal(user: dict) -> dict:
    """Server-derived principal. Never trust client-supplied role/org/geo."""
    is_super = bool(user.get("is_superadmin"))
    cluster = user.get("cluster", "C1")
    return {
        "user_id": str(user["_id"]),
        "email": user["email"],
        "name": user.get("name", ""),
        "cluster": cluster,
        "org_id": user.get("org_id"),
        "org_name": user.get("org_name"),
        "geo_scope": user.get("geo_scope", ["*"]),
        "geo_scope_label": user.get("geo_scope_label", "Nasional / Seluruh Indonesia"),
        "is_superadmin": is_super,
        "decision_level": CLUSTERS.get(cluster, {}).get("decision_level", "L2"),
        "permissions": perms_for(cluster, is_super),
    }


async def get_current_user(request: Request) -> dict:
    token = request.cookies.get("access_token")
    if not token:
        auth = request.headers.get("Authorization", "")
        if auth.startswith("Bearer "):
            token = auth[7:]
    if not token:
        raise HTTPException(status_code=401, detail="Not authenticated")
    try:
        payload = jwt.decode(token, _secret(), algorithms=[JWT_ALGORITHM])
        if payload.get("type") != "access":
            raise HTTPException(status_code=401, detail="Invalid token type")
        user = await db.users.find_one({"_id": ObjectId(payload["sub"])})
        if not user:
            raise HTTPException(status_code=401, detail="User not found")
        return build_principal(user)
    except jwt.ExpiredSignatureError:
        raise HTTPException(status_code=401, detail="Token expired")
    except jwt.InvalidTokenError:
        raise HTTPException(status_code=401, detail="Invalid token")


def require(permission: str):
    async def _dep(principal: dict = Depends(get_current_user)) -> dict:
        if permission not in principal["permissions"]:
            raise HTTPException(status_code=403, detail="Forbidden: insufficient permission")
        return principal
    return _dep


# ---- brute-force / login lockout ----
FAIL_LIMIT = 5
LOCK_MINUTES = 15


async def check_lockout(identifier: str):
    rec = await db.login_attempts.find_one({"_id": identifier})
    if rec and rec.get("locked_until"):
        locked_until = datetime.fromisoformat(rec["locked_until"])
        if datetime.now(timezone.utc) < locked_until:
            remaining = int((locked_until - datetime.now(timezone.utc)).total_seconds() // 60) + 1
            raise HTTPException(status_code=429,
                                detail=f"Akun terkunci sementara akibat percobaan gagal berulang. Coba lagi dalam {remaining} menit.")


async def register_failed_attempt(identifier: str):
    rec = await db.login_attempts.find_one({"_id": identifier})
    count = (rec.get("count", 0) if rec else 0) + 1
    update = {"count": count, "last_at": datetime.now(timezone.utc).isoformat()}
    if count >= FAIL_LIMIT:
        update["locked_until"] = (datetime.now(timezone.utc) + timedelta(minutes=LOCK_MINUTES)).isoformat()
    await db.login_attempts.update_one({"_id": identifier}, {"$set": update}, upsert=True)
    return count


async def clear_failed_attempts(identifier: str):
    await db.login_attempts.delete_one({"_id": identifier})
