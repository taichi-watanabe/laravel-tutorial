<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    protected $table = 'folders';

    /*
    * フォルダクラスとタスククラスを関連付けするメソッド
    *
    * @return \Illuminate\Database\Eloquent\Relations\HasMany
    */
    public function tasks()
    {
        return $this->hasMany('App\Models\Task');
    }
}


// 超重要 -
// 「テーブル名を複数形にして命名する」にする慣習がある。

// Laravelではモデルクラスがどのテーブルに対応しているかをクラス名から自動的に推定してくれます。Laravel はこの時に「モデルクラスのクラス名の複数形のテーブル」が対応していると解釈して探しにいきます。今回であれば folders テーブルを探しにいくのです。「テーブル名を複数形」にしておけば Laravel が見つけてくれるのです。