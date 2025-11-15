<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Book;
use App\Models\OrderItem;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $books = Book::all();

        foreach ($orders as $order) {
            $selectedBooks = $books->random(rand(1, 3));
            foreach ($selectedBooks as $book) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => rand(1, 3),
                    'price' => $book->price,
                ]);

                // Update stock dan sold_count
                $book->stock -= 1;
                $book->sold_count += 1;
                $book->save();
            }
        }
    }
}
