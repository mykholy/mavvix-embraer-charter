<?php
namespace App\Filament\Resources\ContentEntryResource\Pages;
use App\Filament\Resources\ContentEntryResource;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
class EditRecord extends \Filament\Resources\Pages\EditRecord {
 protected static string $resource=ContentEntryResource::class;
 protected function getHeaderActions():array{return [
  Action::make('restoreRevision')->label('Restore revision as draft')->schema([
   Select::make('revision')->options(fn()=>$this->record->revisions()->latest()->limit(50)->get()->mapWithKeys(fn($r)=>[$r->id=>$r->created_at->toDateTimeString()])->all())->required()
  ])->requiresConfirmation()->action(function(array $data){$revision=$this->record->revisions()->findOrFail($data['revision']);$revision->restoreDraft();Notification::make()->title('Revision restored as draft')->success()->send();$this->redirect(ContentEntryResource::getUrl('edit',['record'=>$this->record]));})
 ];}
}
