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

# GET All User
http://localhost:<port>/user/

Req:{}

Res:{
   id: 1,
   username: "example",
   email: "example@gmail.com",
   role: "admin"
}

# GET User by ID
http://localhost:<port>/user/:id

Req:{}

Res:{
   id: 1,
   username: "example",
   email: "example@gmail.com",
   role: "admin"
}

# Edit User by ID (PUT)
http://localhost:<port>/user/:id

Req:{
   id: 1,
   username:"ricky",
}

Res:{
   id: 1,
   username:"ricky",
   email: "example@gmail.com",
   role: "admin"
}

# Create User (POST)
http://localhost:<port>/userlogin/

Req:{
   username: "example",
   email: "example@gmail.com",
   password: "example123"
}

Res:{
   id: 1,
   username:"ricky",
   email: "example@gmail.com",
   role: "admin"
}

# DELETE User by ID
http://localhost:<port>/user/:id

Req:{}

Res:{
   Deleted user by ID 1.
}

// If user not found

# DELETE User by ID
http://localhost:<port>/user/:id

Req:{}

Res:{
   404 Not found. User might be already deleted, or have not registered yet.
}

# GET User by ID
http://localhost:<port>/user/:id

Req:{}

Res:{
   404 Not found. User might be already deleted, or have not registered yet.
}

# Edit User by ID (PUT)
http://localhost:<port>/user/:id

Req:{
   id: 1,
   username:"ricky",
}

Res:{
   404 Not found. User might be already deleted, or have not registered yet.
}

// if column didn't filled
# Create User (POST)
http://localhost:<port>/userlogin/

Req:{
   username: "example",
   email: "example@gmail.com",
}

Res:{
   Missing required column!
}


