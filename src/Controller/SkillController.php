<?php

namespace App\Controller;

use App\Domain\Skill\ProgressCalculator;
use App\Entity\Skill;
use App\Form\SkillType;
use App\Repository\SkillLogRepository;
use App\Repository\SkillRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/skill')]
final class SkillController extends AbstractController
{
    #[Route(name: 'app_skill_index', methods: ['GET'])]
    public function index(
        SkillRepository $skillRepository,
        SkillLogRepository $skillLogRepository,
        ProgressCalculator $progressCalculator
    ): Response
    {
        $user = $this->getUser();
        if (!$user) {
            throw $this->createAccessDeniedException('Sie müssen eingeloggt sein.');
        }

        $skills = $skillRepository->findBy(['user' => $user]);

        $progressMap = [];

        foreach ($skills as $skill) {
            $logs = $skillLogRepository->findLogsBySkill($skill);

            $progressMap[$skill->getId()] = $progressCalculator->calculateProgress(
                $logs,
                $skill->getGoalHours()
            );
        }

        return $this->render('skill/index.html.twig', [
            'skills' => $skills,
            'progressMap' => $progressMap
        ]);
    }

    #[Route('/new', name: 'app_skill_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $skill = new Skill();

        $form = $this->createForm(SkillType::class, $skill);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($skill);
            $entityManager->flush();

            return $this->redirectToRoute('app_skill_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('skill/new.html.twig', [
            'skill' => $skill,
            'form' => $form,
        ]);
    }

    #[IsGranted('SKILL_VIEW', subject: 'skill')]
    #[Route('/{id}', name: 'app_skill_show', methods: ['GET'])]
    public function show(
        Skill $skill,
        SkillLogRepository $skillLogRepository,
        ProgressCalculator $progressCalculator
    ): Response {
        return $this->render('skill/show.html.twig', [
            'skill' => $skill,
            'progress' => $progressCalculator->calculateProgress($skillLogRepository->findLogsBySkill($skill), $skill->getGoalHours()),
        ]);
    }

    #[IsGranted('SKILL_EDIT', subject: 'skill')]
    #[Route('/{id}/edit', name: 'app_skill_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Skill $skill, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SkillType::class, $skill);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_skill_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('skill/edit.html.twig', [
            'skill' => $skill,
            'form' => $form,
        ]);
    }

    #[IsGranted('SKILL_DELETE', subject: 'skill')]
    #[Route('/{id}', name: 'app_skill_delete', methods: ['POST'])]
    public function delete(Request $request, Skill $skill, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$skill->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($skill);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_skill_index', [], Response::HTTP_SEE_OTHER);
    }
}
