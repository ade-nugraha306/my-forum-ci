# Begin
This forum purpose, is the same as my blog. I'll be rant or giving my opinions. And you (the visitor) can comment on the thread. I also will self hosting my forum.

## Stack that i'll be using
1. Podman and it's container images
2. Nginx
3. Ngrok
4. CodeIgniter 4

## JSON Schema
I'll be using a few endpoints which is:
/user
/post
for now, just 2.

---

/user
# GET All User
http://localhost:<port>/user/

Req:{}

Res:
{
  "status": 200,
  "message": "Fetched all users",
  "data": [
    {
      "id": 1,
      "username": "example",
      "email": "example@gmail.com",
      "role": "admin"
    }
  ]
}

# GET User by ID
http://localhost:<port>/user/:id

Req:{}

Res:
{
  "status": 200,
  "message": "Fetched user by id",
  "data": {
    "id": 1,
    "username": "example",
    "email": "example@gmail.com",
    "role": "admin"
  }
}

Res (404):
{
  "status": 404,
  "message": "User not found"
}

# Edit User by ID (PUT)
http://localhost:<port>/user/:id

Req:
{
  "username": "example",
}


Res:
{
  "status": 200,
  "message": "User successfully updated",
  "data": {
    "id": 1,
    "username": "ricky",
    "email": "example@gmail.com",
    "role": "admin"
  }
}

Res (401):
{
  "status": 401,
  "message": "Unauthorized. Admin access required"
}

Res (404):
{
  "status": 404,
  "message": "User not found"
}

# Create User (POST)
http://localhost:<port>/userlogin/

Req:
{
  "username": "example",
  "email": "example@gmail.com",
  "password": "example123"
}

Res:
{
  "status": 201,
  "message": "User successfully created",
  "data": {
    "id": 1,
    "username": "example",
    "email": "example@gmail.com",
    "role": "user"
  }
}

Res (400):
{
  "status": 400,
  "message": "Missing required fields"
}

# DELETE User by ID
http://localhost:<port>/user/:id

Req:{}

Res:
{
  "status": 200,
  "message": "User deleted successfully"
}

Res (401):
{
  "status": 401,
  "message": "Unauthorized. Admin access required"
}

Res (404):
{
  "status": 404,
  "message": "User not found"
}

---

/post

# GET All posts
http://localhost:<port>/post
Req:{}

Res:
{
  "status": 200,
  "message": "Fetched all posts",
  "data": [
    {
      "id": 1,
      "title": "lorem ipsum",
      "content": "lorem ipsum",
      "createdBy": {
        "userId": 1,
        "email": "example@example.com"
      },
      "createdAt": "2026-01-18T10:00:00Z",
      "editedAt": "2026-01-18T12:00:00Z"
    }
  ]
}


# GET Post by ID
http://localhost:<port>/post/:id
Req:{}

Res:
{
  "status": 200,
  "message": "Fetched post by id",
  "data": {
    "id": 1,
    "title": "lorem ipsum",
    "content": "lorem ipsum",
    "createdBy": {
      "userId": 1,
      "email": "example@example.com"
    },
    "createdAt": "2026-01-18T10:00:00Z",
    "editedAt": "2026-01-18T12:00:00Z"
  }
}

Res (404):
{
   "status": 404,
   "message": "Thread has been removed!"
}

# Edit Post by ID (PUT)
http://localhost:<port>/post/:id
Req:
{
  "title": "updated title",
  "content": "updated content"
}

Res:
{
  "status": 200,
  "message": "Post successfully updated",
  "data": {
    "id": 1,
    "title": "updated title",
    "content": "updated content",
    "editedAt": "2026-01-18T12:30:00Z"
  }
}

Res(401):
{
   "status": 401,
   "message": "You are not the admin, or the owner of this thread!"
}

Res (404):
{
   "status": 404,
   "message": "Thread has been removed!"
}

# Delete Post by ID
http://localhost:<port>/post/:id
Req: {}
Res: 
{
  "status": 200,
  "message": "Post deleted successfully"
}

Res(401):
{
   "status": 401,
   "message": "You are not the admin, or the owner of this thread!"
}

Res (404):
{
   "status": 404,
   "message": "Thread has been removed!"
}

# Creating Posts (POST)
http://localhost:<port>/post/
Req:
{
  "title": "lorem ipsum",
  "content": "lorem ipsum"
}

Res:
{
  "status": 201,
  "message": "Post successfully created",
  "data": {
    "id": 1,
    "title": "lorem ipsum",
    "content": "lorem ipsum",
    "createdBy": {
      "userId": 1,
      "email": "example@example.com"
    },
    "createdAt": "2026-01-18T10:00:00Z",
    "editedAt": null
  }
}

Res(400):
{
   "status": 400,
   "message": "Missing required field!"
} 

--- 

# Database schema 

## Users Database schema

+ id: INT (PK, AI)
+ username: varchar(50)
+ email: varchar(100) UNIQUE
+ profile_picture: varchar(255) default "no-img.jpg"
+ password: varchar(255)
+ role: ENUM('user', 'admin') DEFAULT 'user'
+ created_at: DATETIME
+ updated_at: DATETIME NULL

## Posts Database schema

+ id: INT (PK, AI)
+ title: VARCHAR(150)
+ content: TEXT
+ user_id: INT (FK -> users.id)
+ created_at: DATETIME
+ updated_at: DATETIME NULL
