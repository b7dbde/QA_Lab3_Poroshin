<?php

namespace App\Controller;

/**
 * @class EventsController
 * 
 * @brief Контроллер, обрабатывающий мероприятия
 */
class EventsController extends AbstractController
{
    /**
     * @brief Путь /events/. Выводит информацию о всех имеющихся мероприятиях, имеет фильтр по дате.
     */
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

    /**
     * @brief Путь /events/{id}. Выводит информацию о конкретном мероприятии.
     * 
     * @param int $eventId Path-параметр, Id мероприятия
     */
    public function show(int $eventId)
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