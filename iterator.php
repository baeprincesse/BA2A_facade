<?php

// Iterator interface
interface Iterator {
    public function hasNext(): bool;
    public function next();
}

// Aggregate interface
interface Aggregate {
    public function createIterator(): Iterator;
}

// Concrete Aggregate
class ConcreteAggregate implements Aggregate {
    private $items = [];

    public function addItem($item) {
        $this->items[] = $item;
    }

    public function createIterator(): Iterator {
        return new ConcreteIterator($this->items);
    }
}

// Concrete Iterator
class ConcreteIterator implements Iterator {
    private $items;
    private $position = 0;

    public function __construct($items) {
        $this->items = $items;
    }

    public function hasNext(): bool {
        return $this->position < count($this->items);
    }

    public function next() {
        if ($this->hasNext()) {
            return $this->items[$this->position++];
        }
        return null;
    }
}

// Usage example
$aggregate = new ConcreteAggregate();
$aggregate->addItem("Item 1");
$aggregate->addItem("Item 2");
$aggregate->addItem("Item 3");

$iterator = $aggregate->createIterator();

while ($iterator->hasNext()) {
    echo $iterator->next() . "\n";
}

?>
