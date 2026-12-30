<?php

declare(strict_types=1);

namespace ByTIC\Common\Controllers;

use ByTIC\Controllers\Behaviors\HasRecordPaginator;
use ByTIC\Controllers\Behaviors\Models\HasAfterActions;
use ByTIC\Controllers\Behaviors\Models\HasModelLister;
use Nip\Records\AbstractModels\Record;

/**
 * Lists, edits and deletes models, for users with a role. An action fills the payload, and the page is
 * rendered after it.
 */
abstract class AbstractAdminController extends AbstractController
{
    use HasAfterActions;
    use HasModelLister;
    use HasRecordPaginator;

    protected const ROLE = 'ROLE_ADMIN';
    protected const PAGE_SIZE = 10;

    protected function beforeAction(): void
    {
        $this->denyAccessUnlessGranted(static::ROLE);
        $this->payload()->with(['user' => $this->getUser()]);
    }

    protected function listModels(): void
    {
        $this->doModelsListing();
        $this->payload()->with(['modelManager' => $this->getModelManager()]);
        $this->addModelBreadcrumbs();
    }

    protected function prepareRecordPaginator(): void
    {
        $this->getRecordPaginator()
            ->setPage(max(1, $this->getRequest()->query->getInt('page', 1)))
            ->setItemsPerPage(static::PAGE_SIZE);
    }

    /**
     * Shows the form of a model, or saves it and goes back to the list.
     *
     * @param string $type the action, which also chooses the form class
     */
    protected function editModel(Record $record, string $type, string $title): void
    {
        $form = $this->getModelForm($record, $type);
        if ($form->execute()) {
            $this->setAfterUrl('after-' . $type, $this->getModelManager()->getURL());
            $this->afterActionRedirect($type, $record);
        }

        $this->payload()->with([
            'modelManager' => $this->getModelManager(),
            'item' => $record,
            'form' => $form,
            'title' => htmlspecialchars($title),
        ]);
        $this->addModelBreadcrumbs($title);
    }

    /**
     * For a form that prints $this->csrf('delete').
     */
    protected function deleteModel(Record $record): void
    {
        $this->denyInvalidCsrfToken('delete');
        $record->delete();
        $this->deleteRedirect($record);
    }

    protected function addModelBreadcrumbs(?string $current = null): void
    {
        $manager = $this->getModelManager();
        $breadcrumbs = $this->getView()->Breadcrumbs();
        $breadcrumbs->addItem($manager->getLabel('title'), $manager->getURL());
        if ($current !== null) {
            $breadcrumbs->addItem(htmlspecialchars($current));
        }
    }
}
