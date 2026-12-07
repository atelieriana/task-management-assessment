# Task Management

# Stack
1. [Laravel 13](https://laravel.com): Main framework
2. [Yajra Datatables](https://yajrabox.com/docs/laravel-datatables/13.0/): Datatables dependency
3. [SortableJS](https://github.com/sortablejs/Sortable): Drag & drop sorting list

# How To run
1. Create docker-compose with config below in deployment directory
    ```yaml
    name: TaskManager
    services:
        app:
            image: ibnuauliana/php83:alpine-nginx-mysql
            container_name: "app"
            working_dir: /application
            ports:
                - "80:80"
            volumes:
                - ../:/application
            depends_on:
                - database
        database:
            image: mysql:oraclelinux9
            container_name: "database"
            ports:
                - "3306:3306"
            volumes:
                - <YOUR_HOST_TARGET_LOCATION>>:/var/lib/mysql
            environment:
                MYSQL_ROOT_PASSWORD: <YOUR_PASSWORD>
                TZ: "Asia/Jakarta"
    ```
2. Change YOUR_HOST_TARGET_LOCATION into your desired location to save your database, this project using virtual mounting to persist database project
3. Change YOUR_PASSWORD into your desired password
4. Run command below to download Laravel 13 framework dependency
    ```bash
    composer install
    ```
5. Copy .env.example and change name file into .env
6. Change DB_PASSWORD to your password that you created in step 3
    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=database
    DB_PORT=3306
    DB_DATABASE=task_manager
    DB_USERNAME=root
    DB_PASSWORD=<YOUR_PASSWORD>
    ```
7. Run command bellow to generate Laravel key
    ```bash
    php artisan key:generate
    ```
8. Run command below to create deployment using docker, enter `deployment` directory
    ```bash
    docker compose up -d
    ```
9. Run command below inside docker container with name app to migrate the database 
    ```bash
    php artisan migrate
    ```
10. Access the application using http://127.0.0.1

# Contact Me
If something goes wrong, you can contact me via email ibnuauliana.work@gmail.com
