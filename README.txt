/your-project
├── /app
│   ├── /controllers
            AuthController.php
│   │   ├── UserController.php
│   │   ├── ProductController.php
│   │   └── CategoryController.php
│   ├── /models
│   │   ├── User.php
│   │   ├── Product.php
│   │   └── Category.php
│   ├── /views
            auth
                login.php
                register.php
                logout.php
│   │   ├── /users
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   └── login.php
│   │   ├── /products
│   │   │   ├── index.php
│   │   │   └── create.php
                detail.php
│   │   ├── /categories
│   │   │   ├── index.php
│   │   │   └── create.php
                detail.php
│   │   └── /layouts
│   │       ├── header.php
│   │       └── footer.php
        routes.php
├── /config
│   ├── Controller.php
│   └── Database.php
├── /public
│   ├── /assets
│   │   ├── /css
│   │   └── /js
│   ├── index.php
├── /core
│   ├── App.php
│   ├── Controller.php
│   ├── Model.php
│   └── functions.php
└── .htaccess
