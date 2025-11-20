<?php

namespace App\Controller;

use PDOException;

/**
 * @class HomeController
 * 
 * @brief Контроллер, обрабатывающий главную страницу
 */
class HomeController extends AbstractController
{
    /**
     * @brief Путь /. Выводит главную страницу с несколькими ближайшими событиями.
     * 
     * \image html image.png
     * 
     */
    public function index()
    {
        $eventRepository = $this->container->get('event_repository');
        $categoryRepository = $this->container->get('category_repository');

        try {
            $events = $eventRepository->findUpcoming(5);
        } catch (\PDOException $e) {
            $events = [];
        }

        $ev = [];

        foreach ($events as $e)
        {
            $r = $e->toArray();
            $r['category_name'] = $categoryRepository->find($e->getCategoryId())->getLocalizedName();
            
            $ev[] = $r;
        }

        $mainEvent = null;

        if (!empty($ev)) {
            $mainEvent = array_shift($ev);
        }

        return $this->view('main', [
            'mainEvent' => $mainEvent,
            'e'         => $ev,
        ]);
    }
}