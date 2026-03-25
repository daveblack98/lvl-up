<?php

namespace App\Controller;

use App\Entity\SkillLog;
use App\Form\SkillLogType;
use App\Repository\SkillLogRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/skill-log')]
final class SkillLogController extends AbstractController
{
    #[Route(name: 'app_skill_log_index', methods: ['GET'])]
    public function index(SkillLogRepository $skillLogRepository): Response
    {
        return $this->render('skill_log/index.html.twig', [
            'skill_logs' => $skillLogRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_skill_log_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $skillLog = new SkillLog();
        $form = $this->createForm(SkillLogType::class, $skillLog);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($skillLog);
            $entityManager->flush();

            return $this->redirectToRoute('app_skill_log_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('skill_log/new.html.twig', [
            'skill_log' => $skillLog,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_skill_log_show', methods: ['GET'])]
    public function show(SkillLog $skillLog): Response
    {
        return $this->render('skill_log/show.html.twig', [
            'skill_log' => $skillLog,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_skill_log_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SkillLog $skillLog, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SkillLogType::class, $skillLog);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_skill_log_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('skill_log/edit.html.twig', [
            'skill_log' => $skillLog,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_skill_log_delete', methods: ['POST'])]
    public function delete(Request $request, SkillLog $skillLog, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$skillLog->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($skillLog);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_skill_log_index', [], Response::HTTP_SEE_OTHER);
    }
}
