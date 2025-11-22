<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'app_etudiant')]
    public function index()
    {
        return new Response("Bonjouur mes etudiants");
    }
    #[Route('/list',  name: 'Liste')]
    public function listEtudiant()
    {
        //liste etudiants
        $etudiants= array("ali", "med");



        // Tableau associatif de modules
        $modules = array(
            array("nom" => "symfony", "id"=>1,
                "enseignant"=>"Ali", "nbrHeures"=>42,"date"=>"12-12-2021"),
            array("nom" => "JEE", "id"=>2,
                "enseignant"=>"Med", "nbrHeures"=>31,"date"=>"12-10-2021"),
            array("nom" => "BD", "id"=>3,
                "enseignant"=>"Islem", "nbrHeures"=>21,"date"=>"12-09-2021")
         );

        // Envoi des deux tableaux à la vue
        return $this->render('etudiant/list.html.twig',
            array(
                'etudiants' => $etudiants,
                'listeModules' => $modules
            ));
    }

    #[Route('/affectation',  name: 'Affectation')]
    public function affecter()
    {
        return $this->render('etudiant/affecter.html.twig');

    }

    #[Route('/indexFils',  name: 'index_fils')]
    public function indexFils()
    {
        $etudiants = ["ali", "med"];

        $modules = [
            ["nom" => "symfony", "id"=>1, "enseignant"=>"Ali", "nbrHeures"=>42,"date"=>"12-12-2021"],
            ["nom" => "JEE", "id"=>2, "enseignant"=>"Med", "nbrHeures"=>31,"date"=>"12-10-2021"],
            ["nom" => "BD", "id"=>3, "enseignant"=>"Islem", "nbrHeures"=>21,"date"=>"12-09-2021"]
        ];

        return $this->render('etudiant/index.html.twig', [
            'etudiants' => $etudiants,
            'listeModules' => $modules
        ]);
    }

}
//return $this->render('etudiant/list.html.twig',
//            array ('etudiants' => $etudiants));

