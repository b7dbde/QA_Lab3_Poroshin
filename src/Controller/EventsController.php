<?php

namespace App\Controller;

class EventsController extends AbstractController
{
    public function index()
    {
        $eventRepository = $this->container->get('event_repository');
        $categoryRepository = $this->container->get('category_repository');

        if (is_null($dateFilter = $this->request->retrieveGetParams('date')))
        {
            $events = $eventRepository->findAll();
        }
        else 
        {
            $events = $eventRepository->findWhen(new \DateTimeImmutable($dateFilter));
        }

        foreach ($events as &$e)
        {
            $categoryName = $categoryRepository->find($e->getCategoryId())->getLocalizedName();
            $e = $e->toArray();
            $e['category_name'] = $categoryName;
        }

        return $this->view('events', [
            'e' => $events,
            'dateFilter' => $dateFilter
        ]);   
    }

    public function show($eventId)
    {        
        $eventRepository = $this->container->get('event_repository');
        $categoryRepository = $this->container->get('category_repository');

        $message = null;

        $event = $eventRepository->find($eventId);

        if ($event === null)
        {
            $message = 'Ошибка: Неверный ID события';
        }
        else
        {
            $categoryName = $categoryRepository->find($event->getCategoryId())->getLocalizedName();
            $event = $event->toArray();
            $event['category_name'] = $categoryName;
        }

        return $this->view('event', [
            'e'         => $event,
            'message'   => $message
        ]);
    }
}