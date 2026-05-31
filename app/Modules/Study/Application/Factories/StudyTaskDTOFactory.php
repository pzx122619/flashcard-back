<?php

namespace App\Modules\Study\Application\Factories;

use App\Modules\Study\Application\DTO\Tasks\FlashcardTaskPayloadDTO;
use App\Modules\Study\Application\DTO\Tasks\MultipleChoiceOptionDTO;
use App\Modules\Study\Application\DTO\Tasks\MultipleChoiceTaskPayloadDTO;
use App\Modules\Study\Application\DTO\Tasks\StudyTaskDTO;
use App\Modules\Study\Application\DTO\Tasks\TypingTaskPayloadDTO;
use App\Modules\Study\Application\Ports\DTO\Flashcard\FlashcardDTO;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;
use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\ValueObjects\FlashcardContent;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Illuminate\Support\Collection;

class StudyTaskDTOFactory
{
    public function __construct(
        private FlashcardReaderInterface $flashcardReader,
    ) {
    }

    public function make(StudyItem $studyItem): StudyTaskDTO
    {
        return match ($studyItem->getNextTaskType()) {
            TaskType::FLASHCARD => $this->makeFlashcardTask($studyItem),
            TaskType::TYPING => $this->makeTypingTask($studyItem),
            TaskType::MULTIPLE_CHOICE => $this->makeMultipleChoiceTask($studyItem),
        };
    }

    private function makeFlashcardTask(StudyItem $studyItem): StudyTaskDTO
    {
        $flashcardContent = $this->getFlashcardContent($studyItem->getFlashcardId());
        $answerDirection = $studyItem->getNextAnswerDirection();

        return new StudyTaskDTO(
            taskType: TaskType::FLASHCARD,
            studyItemId: $studyItem->getId(),
            payload: new FlashcardTaskPayloadDTO(
                front: $flashcardContent->taskFront($answerDirection),
                back: $flashcardContent->taskBack($answerDirection),
            ),
        );
    }

    private function makeTypingTask(StudyItem $studyItem): StudyTaskDTO
    {
        $flashcardContent = $this->getFlashcardContent($studyItem->getFlashcardId());
        $answerDirection = $studyItem->getNextAnswerDirection();

        return new StudyTaskDTO(
            taskType: TaskType::TYPING,
            studyItemId: $studyItem->getId(),
            payload: new TypingTaskPayloadDTO(
                prompt: $flashcardContent->taskFront($answerDirection),
                reveal: $flashcardContent->taskBack($answerDirection),
            ),
        );
    }

    private function makeMultipleChoiceTask(StudyItem $studyItem): StudyTaskDTO
    {
        $flashcardContent = $this->getFlashcardContent($studyItem->getFlashcardId());
        $answerDirection = $studyItem->getNextAnswerDirection();

        $studySession = StudySession::query()->find($studyItem->getStudySessionId());

        $options = new Collection([
            new MultipleChoiceOptionDTO(
                value: $flashcardContent->taskBack($answerDirection),
                isCorrect: true
            )
        ]);

        $optionFlashcards = $this->getFlashcardOptions($studySession->flashcard_set_id, [$studyItem->getFlashcardId()]);

        foreach ($optionFlashcards as $optionFlashcard) {
            $options->push(new MultipleChoiceOptionDTO(
                value: $optionFlashcard->taskBack($answerDirection),
                isCorrect: false
            ));
        }

        return new StudyTaskDTO(
            taskType: TaskType::MULTIPLE_CHOICE,
            studyItemId: $studyItem->getId(),
            payload: new MultipleChoiceTaskPayloadDTO(
                prompt: $flashcardContent->taskFront($answerDirection),
                options: $options->shuffle()->toArray(),
            ),
        );
    }

    public function getFlashcardContent(string $flashcardId): FlashcardContent
    {
        $flashcard = $this->flashcardReader->findFlashcard($flashcardId);

        return $this->buildFlashcardContent($flashcard);
    }

    /**
     * @return Collection<array-key, FlashcardContent>
     */
    private function getFlashcardOptions(string $flashcardSetId, array $excludeFlashcardIds): Collection
    {
        $flashcards =  $this->flashcardReader->getRandomFlashcardsFromSet($flashcardSetId, 3, $excludeFlashcardIds);

        $flashcardOptions = new Collection();
        foreach ($flashcards as $flashcard) {
            $flashcardOptions->push($this->buildFlashcardContent($flashcard));
        }

        return $flashcardOptions;
    }

    private function buildFlashcardContent(FlashcardDTO $flashcard): FlashcardContent
    {
        return new FlashcardContent(
            front: $flashcard->front,
            back: $flashcard->back,
        );
    }
}
