<?php

use App\Models\CustomerDetail;

it('stores customer details from the public order form', function () {
    $response = $this->post(route('customer.store'), [
        'name' => 'Test Customer',
        'number' => '01815490052',
        'address' => 'Hasnabad, Keraniganj, Dhaka',
        'email' => 'customer@example.com',
        'notes' => 'Preferred color: gold',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Customer saved successfully.')
        ->assertRedirect('/');

    expect(CustomerDetail::query()->where('number', '01815490052')->exists())->toBeTrue();

    $this->assertDatabaseHas('customer_details', [
        'name' => 'Test Customer',
        'number' => '01815490052',
        'address' => 'Hasnabad, Keraniganj, Dhaka',
        'email' => 'customer@example.com',
        'notes' => 'Preferred color: gold',
    ]);
});
