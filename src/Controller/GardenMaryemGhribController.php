<?php

namespace App\Controller;

use App\Entity\GardenMaryemGhrib;   
use App\Form\GardenMaryemGhribType;    
use App\Repository\GardenMaryemGhribRepository;   
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;   
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;   

final class GardenMaryemGhribController extends AbstractController
{


        
    #[Route('/gardenmaryemghrib', name: 'app_gardenmaryemghrib')]
    public function index(): Response
    {
        return $this->render('gardenmaryemghrib/index.html.twig', [
            'controller_name' => 'GardenMaryemGhribController',
        ]);
    }

   

    #[Route('/gardenmaryemghrib/list', name:'app_gardenmaryemghrib_list')]
    public function gardenList(GardenMaryemGhribRepository $gardenRepository): Response {
        $gardensDB = $gardenRepository->findAll();
        return $this->render('gardenmaryemghrib/list.html.twig', [
            'gardens' => $gardensDB
        ]);
    }


    #[Route('/gardenmaryemghrib/details/{id}', name:'app_gardenmaryemghrib_details')]
    public function gardenDetails($id, GardenMaryemGhribRepository $gardenRepository): Response {
        $gardenDB = $gardenRepository->find($id);
        return $this->render('gardenmaryemghrib/details.html.twig', [
            "title" => "Garden Details",
            'garden' => $gardenDB
        ]);
    }

    


    

    #[Route('/gardenmaryemghrib/create', name:'app_gardenmaryemghrib_create')]
    public function createGarden(Request $request, EntityManagerInterface $em) {
        $garden = new GardenMaryemGhrib();
        $form = $this->createForm(GardenMaryemGhribType::class, $garden);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            dump($garden);
            $em->persist($garden);
            $em->flush();
            return $this->redirectToRoute('app_gardenmaryemghrib_list');
        }
        return $this->render('gardenmaryemghrib/form.html.twig', [
            "title" => "Create a new Garden",
            "form" => $form
        ]);
    }



    //-----------------------------------UPDATE avec formulaire-----------------------------------------------

    #[Route('/gardenmaryemghrib/update/{id}', name:'app_gardenmaryemghrib_update')]
    public function updateGarden($id, Request $request, EntityManagerInterface $em, GardenMaryemGhribRepository $gardenRepository) {
        $garden = $gardenRepository->find($id);
        $form = $this->createForm(GardenMaryemGhribType::class, $garden);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->flush();
            return $this->redirectToRoute('app_gardenmaryemghrib_list');
        }
        return $this->render('gardenmaryemghrib/form.html.twig', [
            "title" => "Update Garden",
            "form" => $form
        ]);
    }

    //--------------------------------------------DELETE--------------------------------------------------

    #[Route('/gardenmaryemghrib/delete/{id}', name:'app_gardenmaryemghrib_delete')]
    public function deleteGarden($id, GardenMaryemGhribRepository $gardenRepository, EntityManagerInterface $em) {
        $garden = $gardenRepository->find($id);
        $em->remove($garden);
        $em->flush();
        return $this->redirectToRoute('app_gardenmaryemghrib_list');
    }
}
