<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use App\Models\Darticle;
use App\Models\Entrstock;
use App\Models\Sortstock;
use App\Models\Listedetail;
use App\Livewire\Traits\WithConfirmAction;
use Illuminate\Support\Facades\Auth;
use Exception;

class CreateSortied extends Component
{
    use WithConfirmAction;
    
    public $article_id1='0';
    public $article_id2='0';
    public $article_id3='0';
    public $recherche_article;
    public $sor_qte=0;
    public $ent_qte2;
    public $ent_qte2_par_1;
    public $sor_qte_dispo=0;
    public $sor_prix_achat;
    public $sor_prix_vente;
    public $sor_date;
    public $sor_observations;
    public $ent_observations;
    public $nprix_achat=0;
    public $nprix_vente=0;
    public $current_article1=null;
    public $current_article2=null;
    public $current_darticle=null;
    
    public function mount()
    {
        $this->sor_date = now()->format('Y-m-d');
    }
    
    protected function confirmActionMessage(): string
    {
        return __("Attention, cette opération est irréversible !!");
    }
    
    public function confirmStore()
    {
        $this->actionConfirmed = true;
        $this->store(new Sortstock());
    }
    
    public function clickArticle(){
        $this->recherche_article = "";
    }
    
    // Déclenché quand on tape dans la recherche
    public function updatedRechercheArticle($value)
    {
        if (empty($value)) {
            $this->article_id1 = '0';
            return;
        }

        $article = Article::where('id', $value)
                          ->orWhere('ar_lib', 'like', '%' . $value . '%')
                          ->orWhere('ar_reference', $value)
                          ->orWhere('ar_codebarre', $value)
                          ->first();

        if ($article) {
            $darticle = Darticle::where('dar_principal', $article->id)->first();
            if ($darticle) {
                $this->article_id1 = $darticle->id;
            } else {
                $this->article_id1 = '0';
            }
        } else {
            $this->article_id1 = '0';
        }
    }

    // Déclenché quand on sélectionne dans le <select>
    public function updatedArticleId1($value)
    {
        // On vide la recherche quand on sélectionne manuellement
        $this->recherche_article = "";
        
        if ($value == '0') {
            $this->current_darticle = null;
            $this->current_article1 = null;
            $this->current_article2 = null;
            $this->article_id2 = '0';
            $this->article_id3 = '0';
            $this->sor_qte_dispo = 0;
            $this->nprix_achat = 0;
            $this->nprix_vente = 0;
        }
    }
    
    public function confirmer(){
        $this->render();
    }
    
    public function rechercher_article(){}
    
    public function rules()
    {
        $rules = [];
        $rules["sor_qte"] = "integer|required|min:1|lte:sor_qte_dispo";
        $rules["article_id1"] = "required|gt:0";
        $rules["sor_date"] = "date|required";
        $rules["sor_observations"] = "";
        return $rules;
    }
    
    public function store(Sortstock $sortie)
    {
        $this->validate();
        
        if (!$this->actionConfirmed) {
            $this->askConfirmAction();
            return;
        }
        
        $this->sor_observations='detail';
        $this->ent_observations='detail';
        
        try {
            if (!$this->current_article1 || !$this->current_article2) {
                return redirect()->route('darticles.listedetails.operation')->with('danger', 'Articles introuvables.');
            }

            $listedetail = new Listedetail;
            $listedetail->lds_principal = $this->current_article1->id;
            $listedetail->lds_detail = $this->current_article2->id;
            $listedetail->lds_qte_pr = $this->sor_qte;
            $listedetail->lds_qte_pr_par_ds = $this->ent_qte2_par_1;
            $listedetail->lds_qte_ds = $this->ent_qte2;
            $listedetail->save();
            
            $sortie->article_id = $this->current_article1->id;
            $sortie->sor_qte = ($this->sor_qte !== '' && $this->sor_qte !== null) ? $this->sor_qte : 0;
            $sortie->sor_prix_achat = $this->current_article1->ar_prix_achat;
            $sortie->sor_prix_vente = 0;
            $sortie->sor_montant_t_achat = ($sortie->sor_qte) * ($this->current_article1->ar_prix_achat);
            $sortie->sor_montant_t_vente = 0;
            $sortie->sor_date = $this->sor_date;
            $sortie->sor_motif = 'detail';
            $sortie->iddetail = $listedetail->id;
            $sortie->sor_observations = $this->sor_observations;
            $sortie->sor_saisi_par = Auth::user()->id;
            
            $this->current_article1->ar_qte -= $sortie->sor_qte;
            $this->current_article1->save();
            $sortie->save();
            
            $entree = new Entrstock;
            $entree->article_id = $this->current_article2->id;
            $entree->ent_fournisseur = 0;
            $entree->ent_qte = ($this->ent_qte2 !== '' && $this->ent_qte2 !== null) ? $this->ent_qte2 : 0;
            $entree->ent_prix_achat = ($this->nprix_achat !== '' && $this->nprix_achat !== null) ? $this->nprix_achat : 0;
            $entree->ent_prix_vente = ($this->nprix_vente !== '' && $this->nprix_vente !== null) ? $this->nprix_vente : 0;
            $entree->ent_date = $this->sor_date;
            $entree->ent_observations = $this->ent_observations;
            $entree->ent_motif = 'detail';
            $entree->iddetail = $listedetail->id;
            $entree->ent_saisi_par = Auth::user()->id;
            $entree->save();
            
            Actualiser_PAA2($entree->article_id, $entree->ent_qte, $entree->ent_prix_achat, $entree->ent_prix_vente);
            
            $data = "operation de detail article " . $this->current_article1->ar_lib . " en article " . $this->current_article2->ar_lib . " avec enregistrement de la sortie en stock id " . $sortie->id . " et entree " . $entree->id . " ";
            $model = "App\Models\Sortstock";
            trace($data, $model);
            
            $this->actionConfirmed = false;
            return redirect()->route('darticles.listedetails.operation')->with('success', __("L'opération est enregistrée"));     
        } catch (Exception $e) {
            $this->actionConfirmed = false;
            return redirect()->route('darticles.listedetails.operation')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }
    
    public function render()
    {
        if ($this->article_id1 != '0') {
            $this->current_darticle = Darticle::find($this->article_id1);
            
            if ($this->current_darticle) {
                $this->current_article1 = Article::where('id', $this->current_darticle->dar_principal)
                                                 ->where('gerer_stock', 1)
                                                 ->first();
                
                $this->article_id2 = $this->current_darticle->dar_detail;
                $this->current_article2 = Article::find($this->article_id2);
                
                $this->sor_qte_dispo = $this->current_article1 ? $this->current_article1->ar_qte : 0;
                $this->article_id3 = $this->current_article2 ? $this->current_article2->ar_lib : '';
                $this->ent_qte2_par_1 = $this->current_darticle->dar_qte ?? 1;
                
                $qte = is_numeric($this->sor_qte) ? (int)$this->sor_qte : 0;
                $this->ent_qte2 = $this->ent_qte2_par_1 * $qte;
                
                if ($this->current_article1 && $this->ent_qte2_par_1 > 0) {
                    $this->nprix_achat = $this->current_article1->ar_prix_achat / $this->ent_qte2_par_1;
                } else {
                    $this->nprix_achat = 0;
                }
                
                $this->nprix_vente = $this->current_article2 ? $this->current_article2->ar_prix_vente : 0;
            }
        }
        
        if ($this->article_id1 == '0') {
            $this->current_article1 = null;
            $this->article_id2 = '0';
            $this->article_id3 = '0';
            $this->sor_qte_dispo = 0;
            $this->nprix_achat = 0;
            $this->nprix_vente = 0;
        }
        
        if ($this->article_id2 == '0') {
            $this->current_article2 = null;
        }
        
        $articlesList = Darticle::orderBy('id')->get();
        
        return view('livewire.create-sortied', compact('articlesList'));
    }
}