<?php

namespace Database\Seeders;

use App\Models\DriverLocation;
use App\Models\Ride;
use App\Models\RideRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create passengers
        $passenger1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@passenger.com',
            'type' => 'passenger',
        ]);

        $passenger2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@passenger.com',
            'type' => 'passenger',
        ]);

        // Create drivers
        $driver1 = User::create([
            'name' => 'Mike Driver',
            'email' => 'mike@driver.com',
            'type' => 'driver',
        ]);

        $driver2 = User::create([
            'name' => 'Sarah Driver',
            'email' => 'sarah@driver.com',
            'type' => 'driver',
        ]);

        $driver3 = User::create([
            'name' => 'Tom Driver',
            'email' => 'tom@driver.com',
            'type' => 'driver',
        ]);

        // Create driver locations
        DriverLocation::create([
            'driver_id' => $driver1->id,
            'latitude' => 40.7128,
            'longitude' => -74.0060,
            'updated_at' => now(),
        ]);

        DriverLocation::create([
            'driver_id' => $driver2->id,
            'latitude' => 40.7589,
            'longitude' => -73.9851,
            'updated_at' => now(),
        ]);

        DriverLocation::create([
            'driver_id' => $driver3->id,
            'latitude' => 40.7306,
            'longitude' => -73.9352,
            'updated_at' => now(),
        ]);


        // Completed ride
        $ride1 = Ride::create([
            'passenger_id' => $passenger1->id,
            'driver_id' => $driver1->id,
            'pickup_latitude' => 40.7128,
            'pickup_longitude' => -74.0060,
            'destination_latitude' => 40.7580,
            'destination_longitude' => -73.9855,
            'status' => 'completed',
            'passenger_completed_at' => now()->subHours(2),
            'driver_completed_at' => now()->subHours(2),
        ]);

        RideRequest::create([
            'ride_id' => $ride1->id,
            'driver_id' => $driver1->id,
            'status' => 'approved',
        ]);

        // In progress ride
        $ride2 = Ride::create([
            'passenger_id' => $passenger2->id,
            'driver_id' => $driver2->id,
            'pickup_latitude' => 40.7489,
            'pickup_longitude' => -73.9680,
            'destination_latitude' => 40.7614,
            'destination_longitude' => -73.9776,
            'status' => 'in_progress',
        ]);

        RideRequest::create([
            'ride_id' => $ride2->id,
            'driver_id' => $driver2->id,
            'status' => 'approved',
        ]);

        // Pending ride
        $ride3 = Ride::create([
            'passenger_id' => $passenger1->id,
            'pickup_latitude' => 40.7306,
            'pickup_longitude' => -73.9352,
            'destination_latitude' => 40.7489,
            'destination_longitude' => -73.9680,
            'status' => 'pending',
        ]);

        // Requested ride (driver requested but not approved yet)
        $ride4 = Ride::create([
            'passenger_id' => $passenger2->id,
            'pickup_latitude' => 40.7580,
            'pickup_longitude' => -73.9855,
            'destination_latitude' => 40.7128,
            'destination_longitude' => -74.0060,
            'status' => 'requested',
        ]);

        RideRequest::create([
            'ride_id' => $ride4->id,
            'driver_id' => $driver1->id,
            'status' => 'pending',
        ]);

        RideRequest::create([
            'ride_id' => $ride4->id,
            'driver_id' => $driver3->id,
            'status' => 'pending',
        ]);

        // Passenger completed ride
        $ride5 = Ride::create([
            'passenger_id' => $passenger1->id,
            'driver_id' => $driver3->id,
            'pickup_latitude' => 40.7614,
            'pickup_longitude' => -73.9776,
            'destination_latitude' => 40.7306,
            'destination_longitude' => -73.9352,
            'status' => 'passenger_completed',
            'passenger_completed_at' => now()->subMinutes(30),
        ]);

        RideRequest::create([
            'ride_id' => $ride5->id,
            'driver_id' => $driver3->id,
            'status' => 'approved',
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Sample accounts created:');
        $this->command->info('Passengers: john@passenger.com, jane@passenger.com');
        $this->command->info('Drivers: mike@driver.com, sarah@driver.com, tom@driver.com');
    }
}