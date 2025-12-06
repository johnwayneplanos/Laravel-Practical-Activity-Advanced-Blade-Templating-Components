<?php

Route::get('/users', function () {
    $users = collect([
        (object)['id'=>1, 'name'=>'Wayne', 'email'=>'Wayne@test.com', 'bio'=>'Hello!', 'active'=>true, 'birthdate'=>'2005-08-22'],
        (object)['id'=>2, 'name'=>'LeBron', 'email'=>'bronn@test.com', 'bio'=>'im the king', 'active'=>true, 'birthdate'=>'1985-04-10'],
        (object)['id'=>3, 'name'=>'Spongebob', 'email'=>'bob@test.com', 'bio'=>'hahaa', 'active'=>false, 'birthdate'=>'1997-04-10'],
        (object)['id'=>4, 'name'=>'Mark', 'email'=>'mark@test.com', 'bio'=>'tahimik lang', 'active'=>true, 'birthdate'=>'1993-04-10'],
        (object)['id'=>5, 'name'=>'Steph', 'email'=>'steph@test.com', 'bio'=>'shooter', 'active'=>true, 'birthdate'=>'1997-04-10'],
        (object)['id'=>6, 'name'=>'Kai', 'email'=>'kaii@test.com', 'bio'=>'whats up chat', 'active'=>false]
    ]);

    return view('users.index', compact('users'));
})->name('users.index');

Route::get('/users/{id}', function ($id) {
    $users = collect([
        1 => (object)['id'=>1, 'name'=>'Wayne', 'email'=>'Wayne@test.com', 'bio'=>'Hello!', 'active'=>true, 'birthdate'=>'2005-08-22'],
        2 => (object)['id'=>2, 'name'=>'LeBron', 'email'=>'bronn@test.com', 'bio'=>'im the king', 'active'=>true, 'birthdate'=>'1985-04-10'],
        3 => (object)['id'=>3, 'name'=>'Spongebob', 'email'=>'bob@test.com', 'bio'=>'hahaa', 'active'=>false, 'birthdate'=>'1997-04-10'],
        4 => (object)['id'=>4, 'name'=>'Mark', 'email'=>'mark@test.com', 'bio'=>'tahimik lang', 'active'=>true, 'birthdate'=>'1993-04-10'],
        5 => (object)['id'=>5, 'name'=>'Steph', 'email'=>'steph@test.com', 'bio'=>'shooter', 'active'=>true, 'birthdate'=>'1997-04-10'],
        6 => (object)['id'=>6, 'name'=>'Kai', 'email'=>'kaii@test.com', 'bio'=>'whats up chat', 'active'=>false]
    ]);

    $user = $users[$id];

    return view('users.show', compact('user'));
})->name('users.show');

Route::get('/', function () {
     return redirect()->route('users.index');
});





