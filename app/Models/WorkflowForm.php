<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WorkflowForm extends Model { protected $fillable=['internship_id','form_key','data','status']; protected function casts(): array { return ['data'=>'array']; } public function internship(){return $this->belongsTo(Internship::class);} }
