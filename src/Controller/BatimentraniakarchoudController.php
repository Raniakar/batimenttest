<?php

namespace App\Controller;
use App\Entity\Batimentraniakarchoud;
use App\Form\BatimentType;
use App\Repository\BatimentraniakarchoudRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;



final class BatimentraniakarchoudController extends AbstractController
{
    #[Route('/batimentraniakarchoud', name: 'app_batimentraniakarchoud')]
    public function index(): Response
    {
        return $this->render('batimentraniakarchoud/index.html.twig', [
            'controller_name' => 'BatimentraniakarchoudController',
        ]);
    }
     #[Route('/batimentraniakarchoud/list', name: 'app_batimentraniakarchoud_list')]
    public function list(BatimentraniakarchoudRepository $BatimentraniakarchoudRepository): Response
    {   
        $Batiment = $BatimentraniakarchoudRepository->findAll();
        return $this->render('batimentraniakarchoud/list.html.twig', [
            'batiment' => $Batiment,
        ]);
    }
     #[Route('/batimentraniakarchoud/details/{id}', name: 'app_batimentraniakarchoud_details')]
    public function details($id, BatimentraniakarchoudRepository $BatimentraniakarchoudRepository): Response{
    
       $Batimentraniakarchoud =$BatimentraniakarchoudRepository->find($id);
        return $this->render('batimentraniakarchoud/details.html.twig', [
            "batiment" => $Batimentraniakarchoud,
            "title" => "batiment Details",
        ]);
    }
    

    #[Route('/Batimentraniakarchoud/create', name:'app_Batimentraniakarchoud_create')]
    public function createBatimentraniakarchoud(Request $request, EntityManagerInterface $em){
        $Batimentraniakarchoud = new Batimentraniakarchoud();
     
        $form= $this->createForm(BatimentType::class, $Batimentraniakarchoud);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($Batimentraniakarchoud);
            $em->flush();
            return $this->redirectToRoute('app_batimentraniakarchoud_list');
        }
        return $this->render('batimentraniakarchoud/form.html.twig', [
            "title" => "Create Abatiment",
            "form" => $form
        ]);
    }
    
    #[Route('/Batimentraniakarchoud/update/{id}', name:'app_Batiment_update')]
    public function updateBatimentraniakarchoud($id, Request $request, BatimentraniakarchoudRepository $BatimentraniakarchoudRepository, EntityManagerInterface $em){
        $Batimentraniakarchoud= $BatimentraniakarchoudRepository->find($id);
       
        $form= $this->createForm(BatimentType::class, $Batimentraniakarchoud);
        $form->handleRequest($request);
        if($form->isSubmitted()){
           
            $em->flush();
            return $this->redirectToRoute('app_batimentraniakarchoud_list');
        }
        return $this->render('Batimentraniakarchoud/form.html.twig', [
            "title" => "Update Batiment ",
            "form" => $form
        ]);
    }

    #[Route('/Batimentraniakarchoud/delete/{id}', name:'app_Batiment_delete')]
    public function deleteAuthor($id, EntityManagerInterface $em, BatimentraniakarchoudRepository $BatimentraniakarchoudRepository){
        $Batiment = $BatimentraniakarchoudRepository->find($id);
        $em->remove($Batiment);
        $em->flush();
        return $this->redirectToRoute('app_batimentraniakarchoud_list');
       return $this->render('Batimentraniakarchoud/form.html.twig', [
            "title" => " delete Batiment ",
            "form" => $form
        ]);
    }

}


    
