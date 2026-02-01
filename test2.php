<?php

class CoffeeShopFacade {
    private $inventory;
    private $payment;
    private $coffeeMachine;
    private $notification;
    //constructor
    public function __construct() {
        // The facade creates and manages all the complex systems
        $this->inventory = new InventorySystem();
        $this->payment = new PaymentSystem();
        $this->coffeeMachine = new CoffeeMachine();
        $this->notification = new NotificationSystem();
    }
public function orderCoffee($coffeeType, $withMilk = false, $sugar = 0) {
    echo " Placing order for $coffeeType...\n";
    
    // 1. CHECK INVENTORY (hidden from customer)
    $this->inventory->checkStock("coffee_beans", 1);
    if ($withMilk) {
        $this->inventory->checkStock("milk", 1);
    }
    
    // 2. PROCESS PAYMENT (hidden from customer)
    
    $amount = $this->calculatePrice($coffeeType, $withMilk);
    $paymentId = $this->payment->processPayment($amount, "credit_card");
    
    // 3. MAKE COFFEE (hidden from customer)
    $this->coffeeMachine->brewCoffee($coffeeType);
    if ($withMilk) {
        $this->coffeeMachine->addMilk();
    }
    if ($sugar > 0) {
        $this->coffeeMachine->addSugar($sugar);
    }
    
    // 4. UPDATE INVENTORY (hidden from customer)
    // $this->inventory->updateStock("coffee_beans", 1);
    // if ($withMilk) {
    //     $this->inventory->updateStock("milk", 1);
    // }
    
    // 5. NOTIFY CUSTOMER
    $this->notification->sendOrderReady($paymentId);
    
    echo "Your $coffeeType is ready!\n";
    return $paymentId;
}
}
?>