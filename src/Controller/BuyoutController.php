<?php

namespace App\Controller;

class BuyoutController extends AbstractController
{
    public function show($eventId)
    {
        $eventRepository = $this->container->get('event_repository');
        $categoryRepository = $this->container->get('category_repository');

        $message = null;

        $event = $eventRepository->find($eventId);
    
        if ($event === null)
        {
            $message = "Ошибка: Мероприятие не найдено";
        }

        if ($this->request->retrieveGetParams('error') === 'wrong_email')
        {
            $message = "Ошибка: Неверный Email";
        }

        $categoryName = $categoryRepository->find($event->getCategoryId())->getLocalizedName();

        $event = $event->toArray();
        $event['category_name'] = $categoryName;

        return $this->view('buyout', [
            'message'   => $message,
            'e'         => $event
        ]); 
    }

    public function buy($eventId)
    {
        $eventRepository = $this->container->get('event_repository');
        $purchaseService = $this->container->get('purchase_service');

        $event = $eventRepository->find($eventId);

        $purchaseService->proceed($event, $this->request->retrievePostParams('email'));

        header('Location: /');
    }
}