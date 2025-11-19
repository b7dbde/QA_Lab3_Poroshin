<?php

use App\Service\PurchaseService;
use App\Repository\Interface\EventRepository;
use App\Repository\Interface\TransactionRepository;
use App\Entity\Event;
use App\Entity\Transaction;
use App\Exception\ValidationException;
use App\Exception\DomainException;

// this function runs before every test in this file
beforeEach(function () {
    $this->eventRepository = $this->createMock(EventRepository::class);
    $this->transactionRepository = $this->createMock(TransactionRepository::class);

    $this->service = new PurchaseService(
        $this->eventRepository,
        $this->transactionRepository
    );
});

test('it creates a transaction and decrements a total ticket count', function () {
    $this->event = $this->createMock(Event::class);
    $this->event->method('getId')->willReturn(10);
    
    $this->event
        ->method('getTicketCurrentCount')
        ->willReturn(5);

    // ---

    $this->transactionRepository
        ->expects($this->once())
        ->method('add'); // it calls a method for creating a transaction entry

    $this->event
        ->expects($this->once())
        ->method('setTicketCurrentCount')
        ->with(4); // it calls a method to set a new value to event tickets count

    $this->eventRepository
        ->expects($this->once())
        ->method('update'); // it calls a method to update event entry

    $transaction = $this->service->proceed($this->event, 'some@email.com');

    expect($transaction)->toBeInstanceOf(Transaction::class); // the result value is instance of transaction class
});

test('it throws exception when email is invalid', function () {
    $this->event = $this->createMock(Event::class);
    $this->event->method('getId')->willReturn(10);
    
    $this->event
        ->method('getTicketCurrentCount')
        ->willReturn(5);

    // ---

    $this->service->proceed($this->event, 'somestring');
})->throws(ValidationException::class, 'Wrong email');

test('it throws exception when tickets count at zero', function () {
    $this->event = $this->createMock(Event::class);
    $this->event->method('getId')->willReturn(10);
    
    $this->event
        ->method('getTicketCurrentCount')
        ->willReturn(0);

    // ---

    $this->service->proceed($this->event, 'some@email.com');
})->throws(DomainException::class, 'No tickets available');

test('borderline case: the last ticket can be booked', function () {
    $this->event = $this->createMock(Event::class);
    $this->event->method('getId')->willReturn(10);
    
    $this->event
        ->method('getTicketCurrentCount')
        ->willReturn(1);

    // ---

    $this->transactionRepository
        ->expects($this->once())
        ->method('add'); // it creates new transaction entry

    $this->event
        ->expects($this->once())
        ->method('setTicketCurrentCount')
        ->with(0); // it zeroes tickets count

    $this->eventRepository
        ->expects($this->once())
        ->method('update')
        ->with($this->event); // it updates event entry

    $transaction = $this->service->proceed($this->event, 'some@email.com');

    expect($transaction)->toBeInstanceOf(Transaction::class);
});

test('it makes user input validation first', function () {
    $this->event = $this->createMock(Event::class);
    $this->event->method('getId')->willReturn(10);
    
    $this->event
        ->method('getTicketCurrentCount')
        ->willReturn(0);

    // ---

    $this->service->proceed($this->event, 'somestring');
})->throws(ValidationException::class, 'Wrong email'); // the validation exception should pop-up first

test('the return object has correct properties', function () {
    $this->event = $this->createMock(Event::class);
    $this->event->method('getId')->willReturn(10);
    
    $this->event
        ->method('getTicketCurrentCount')
        ->willReturn(5);

    // ---

    $transaction = $this->service->proceed($this->event, 'some@email.com');

    expect($transaction)->toBeInstanceOf(Transaction::class)
        ->and($transaction->getEventId())->toBe(10) // transaction object has correct event relation
        ->and($transaction->getEmail())->toBe('some@email.com'); // transaction object has correct email
});
