# requirements


# clone https://github.com/shincy-ramesh/event_management.git 

# cd event-management-system 
to reach the project folder

# run php artisan serve 



project creation

1.composer create-project laravel/laravel event-management-system
2.composer require laravel/sanctum
3.create models Events & database migration 
    php artisan make:model -m

4.create route and controller
    php artisan install:api
    php artisan make:controller UserRegistrationController
    php artisan make:controller EventsController

