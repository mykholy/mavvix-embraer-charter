<?php
namespace App\Filament\Support;
use App\Models\MediaAsset;
use Filament\Forms\Components\Select;
class MediaPicker{
 public static function make(string $field='library_image',string $label='Reuse image from media library'):Select{
  return Select::make($field)->label($label)->helperText('When selected, this image takes precedence over the direct upload. Clear to use the direct image.')
   ->searchable()->options(fn()=>MediaAsset::query()->orderBy('name')->limit(50)->pluck('name','path')->all())
   ->getSearchResultsUsing(fn(string $search)=>MediaAsset::query()->where(fn($q)=>$q->where('name','like','%'.$search.'%')->orWhere('collection','like','%'.$search.'%'))->orderBy('name')->limit(50)->pluck('name','path')->all())
   ->getOptionLabelUsing(fn($value)=>MediaAsset::where('path',$value)->value('name'))
   ->exists('media_assets','path');
 }
}
