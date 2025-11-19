<?php

namespace App\Service;

use App\Repository\Interface\EventRepository;
use App\Repository\Interface\TransactionRepository;
use App\Entity\Transaction;
use App\Exception\DomainException;
use App\Exception\ValidationException;

class PurchaseService
{
    public function __construct(
        private EventRepository $eventRepository,
        private TransactionRepository $transactionRepository,
    )
    {}

    public function proceed($event, $email): Transaction
    {
        $ticketCurrentCount = $event->getTicketCurrentCount();

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            throw new ValidationException("Wrong email");
        }    

        if ($ticketCurrentCount === 0)
        {
            throw new DomainException("No tickets available");
        }

        $transaction = new Transaction(null, $event->getId(), $email);
        
        $this->transactionRepository->add($transaction);

        $event->setTicketCurrentCount($event->getTicketCurrentCount() - 1);

        $this->eventRepository->update($event);

        return $transaction;
    }
}