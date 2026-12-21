<?php

use App\Models\Testimonial;
use Illuminate\Database\Migrations\Migration;

/** Testimonials now match the live /testimonials page (the old seeded four mentioned Edinburgh and the Highlands). Only replaced while still the original seeded set. */
return new class extends Migration
{
    public function up(): void
    {
        $old = ['Hannah & Tom', 'Emily R.', 'James and Olivia M.', 'Michael D.'];
        if (Testimonial::pluck('name')->sort()->values()->all() !== collect($old)->sort()->values()->all()) {
            return;
        }
        Testimonial::query()->delete();
        foreach ([
            ['Patricia H.', '3 days ago', '“Wonderful time on our 9-day private driver tour through London, the Cotswolds, and North Wales! Tina Bennett set everything up smoothly—even with our last-minute changes—and Conwy Castle was unforgettable.”'],
            ['David G.', '5 days ago', '“We just got back from a 10-day self-driving trip across southern England! Jessica Murphy listened to everything we wanted, booked amazing country-house stays, and made every stop effortless.”'],
            ['Stephanie V.', '7 days ago', '“Wales exceeded every expectation! Daniel Mahon planned an 11-day route through Eryri (Snowdonia), Portmeirion, and the Lake District with charming local inns we never would have found on our own.”'],
            ['Karen W.', '1 week ago', '“Our first trip to England couldn’t have gone more smoothly! Mark Hyland organized an 8-day scenic rail journey connecting London, Bath, and York with boutique hotels right near every station.”'],
            ['Rachel K.', '2 weeks ago', '“As a solo traveler, I felt completely supported from start to finish. Sophie crafted a 9-day coastal itinerary through Cornwall and Pembrokeshire with welcoming B&Bs and breathtaking cliff walks.”'],
            ['Michael O.', '2 weeks ago', '“Ben Kilmurray planned a custom 8-day England and Wales itinerary for three generations of our family. From Stratford-upon-Avon to Cardiff Castle, everything ran like clockwork without any stress!”'],
        ] as $i => [$n, $l, $q]) {
            Testimonial::create(['name' => $n, 'location' => $l, 'quote' => $q, 'is_placeholder' => false, 'sort_order' => $i]);
        }
    }

    public function down(): void
    {
    }
};
