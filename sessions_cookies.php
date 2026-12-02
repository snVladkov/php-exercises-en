<?php
    // login page

    // array with users login data 
    $users = [
        [
            'email' => 'john@gmail.com',
            'password' => '123456',
            'name' => 'John Jones',
        ],
        [
            'email' => 'ana@gmail.com',
            'password' => 'qwerty',
            'name' => 'Ana Smith',
        ],
        [
            'email' => 'ivan@gmail.com',
            'password' => 'asd123',
            'name' => 'Ivan Ivanov',
        ],
    ];

?>

<div class="row">
    <div class="col-12 col-md-6 col-lg-4 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title text-center mb-4">Sign In</h4>
                <form>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</div>
