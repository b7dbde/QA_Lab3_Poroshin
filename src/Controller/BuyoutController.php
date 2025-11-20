<?php

namespace App\Controller;

/**
 * @class BuyoutController
 * 
 * @brief Контроллер, обрабатывающий покупку
 */
class BuyoutController extends AbstractController
{
    /**
     * @brief Путь /events/{id}/. Выводит детали мероприятия и форму покупки.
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

    /**
     * @brief Путь /events/{id}/process. Обрабатывает форму покупки.
     * 
     * @param int $eventId Path-параметр, Id мероприятия
     */
    public function buy($eventId)
    {
        $eventRepository = $this->container->get('event_repository');
        $purchaseService = $this->container->get('purchase_service');

        $event = $eventRepository->find($eventId);

        $purchaseService->proceed($event, $this->request->retrievePostParams('email'));

        header('Location: /');
    }
}