<?php
namespace app\controllers;

use Yii;
use app\models\Factura;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class FacturaController extends Controller
{
    // El borrado solo se permite al enviar un formulario POST
    public function behaviors() {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    //findbyid
    protected function findModel($id) {
        $model = Factura::findOne($id);
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La factura no existe.');
    }

    // Muestra listado de facturas
    public function actionIndex() {
        $dataProvider = new ActiveDataProvider([
            'query' => Factura::find()->orderBy(['id' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [    //views/index.php 
            'dataProvider' => $dataProvider,    
        ]);
    }

    public function actionCreate() {
        $model = new Factura();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Factura creada correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Factura actualizada correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id) {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Factura eliminada.');
        return $this->redirect(['index']);
    }

}
