<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TodoController extends AbstractController
{
    // On stocke les tâches en session (pas de BDD pour l'instant)
    #[Route('/todos', name: 'app_todo_index')]
    public function index(Request $request): Response
    {
        // 1. Récupérer la session Symfony
        $session = $request->getSession();

        // 2. Lire les tâches déjà enregistrées (tableau vide par défaut)
        $todos = $session->get('todos', []);

        // 3. Si le formulaire est soumis (bouton "Ajouter" cliqué)
        if ($request->isMethod('POST')) {

            // 4. Lire la valeur tapée dans le champ "titre"
            $titre = $request->request->get('titre');

            // 5. Vérifier que le champ n'est pas vide
            if ($titre) {

                // 6. Ajouter la nouvelle tâche au tableau
                $todos[] = [
                    'titre'   => $titre,
                    'fait'    => false,
                ];

                // 7. Sauvegarder le tableau mis à jour en session
                $session->set('todos', $todos);
            }

            // 8. Rediriger pour éviter la re-soumission au rechargement
            return $this->redirectToRoute('app_todo_index');
        }

        // 9. Afficher la page avec la liste des tâches
        return $this->render('todo/index.html.twig', [
            'todos' => $todos,
        ]);
    }

    // Route pour cocher/décocher une tâche
    #[Route('/todos/toggle/{index}', name: 'app_todo_toggle')]
    public function toggle(Request $request, int $index): Response
    {
        $session  = $request->getSession();
        $todos    = $session->get('todos', []);

        // Inverser l'état "fait" de la tâche
        if (isset($todos[$index])) {
            $todos[$index]['fait'] = !$todos[$index]['fait'];
            $session->set('todos', $todos);
        }

        return $this->redirectToRoute('app_todo_index');
    }

    // Route pour supprimer une tâche
    #[Route('/todos/delete/{index}', name: 'app_todo_delete')]
    public function delete(Request $request, int $index): Response
    {
        $session = $request->getSession();
        $todos   = $session->get('todos', []);

        // Supprimer la tâche et réindexer le tableau
        unset($todos[$index]);
        $todos = array_values($todos);

        $session->set('todos', $todos);

        return $this->redirectToRoute('app_todo_index');
    }
}