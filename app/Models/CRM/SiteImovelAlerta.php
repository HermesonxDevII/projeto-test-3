<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiteImovelAlerta extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql_crm';

    protected $fillable = [
        'finalidade_id',
        'categoria_tipo_imovel_id',
        'proximidades',
        'precomin',
        'precomax',
        'incluir_iptu_e_cond',
        'aceita_permuta',
        'tourvirtual',
        'vagas',
        'dormitorios',
        'wc',
        'areamin',
        'areamax',
        'site_user_id',
        'ultimo_envio'
    ];

    //relationships
    public function atributos()
    {
        return $this->belongsToMany(Atributo::class, 'site_imovel_alerta_atributo');
    }

    public function categoriaTipoImovel()
    {
        return $this->belongsTo(CategoriaTipoImovel::class, 'categoria_tipo_imovel_id', 'id');
    }

    public function cidades()
    {
        return $this->belongsToMany(Cidade::class, 'site_imovel_alerta_cidade');
    }

    public function bairros()
    {
        return $this->belongsToMany(Bairro::class, 'site_imovel_alerta_bairro');
    }

    //accessors
    public function getPrecominFormatadoAttribute()
    {
        if ($this->precomin) {
            return number_format($this->precomin, 2, ',', '.');
        }

        return null;
    }

    public function getPrecomaxFormatadoAttribute()
    {
        if ($this->precomax) {
            return number_format($this->precomax, 2, ',', '.');
        }

        return null;
    }

    public function getProximidadesArrayAttribute()
    {
        if (!$this->proximidades) {
            return [];
        }

        return explode(',', $this->proximidades);
    }

    public function getTitleAttribute()
    {
        $propertyType = ucfirst($this->getPropertyTypeNameLowercase());
        $firstLocation = $this->getFirstLocationName();
        $moreLocationsText = $this->getMoreLocationsText();

        return "{$propertyType} em {$firstLocation} {$moreLocationsText}";
    }

    public function getDescriptionAttribute()
    {
        $finality = $this->finalidade_id === 1
            ? 'Comprar'
            : 'Alugar';

        $propertyType = $this->getPropertyTypeNameLowercase();
        $firstLocation = $this->getFirstLocationName();
        $moreLocationsText = $this->getMoreLocationsText();
    
        $description = "{$finality} {$propertyType} em {$firstLocation} {$moreLocationsText}";

        $priceMin = $this->precomin_formatado;
        $priceMax = $this->precomax_formatado;

        if ($priceMin && !$priceMax) {
            $description .= " de no mínimo R$ {$priceMin}";
        }

        if ($priceMax && !$priceMin) {
            $description .= " de até R$ {$priceMax}";
        }

        if ($priceMax && $priceMin) {
            $description .= " de R$ {$priceMin} até R$ {$priceMax}";
        }

        if ($this->incluir_iptu_e_cond) {
            $description .= ' incluso condomínio + IPTU';
        }

        return $description;
    }

    private function getPropertyTypeNameLowercase()
    {
        return mb_strtolower($this->categoriaTipoImovel->nome);
    }

    private function getFirstLocationName()
    {
        $firstLocation = '';

        if ($this->cidades()->first() !== null) {
            $firstLocation = $this->cidades()->first()->nome;
        }

        if (!$firstLocation) {
            if ($this->bairros()->first() !== null) {
                $firstLocation = $this->bairros()->first()->nome;
            }
        }

        return $firstLocation;
    }

    private function getMoreLocationsText()
    {
        $moreLocationsText = '';

        $locationsCount = $this->cidades()->count() + $this->bairros()->count();

        if ($locationsCount > 1) {
            $locationsExceptFirstCount = $locationsCount - 1;
        
            $locationsCountText = $locationsExceptFirstCount > 1 ? 'locais' : 'local';

            $moreLocationsText = "(+{$locationsExceptFirstCount} {$locationsCountText})";
        }

        return $moreLocationsText;
    }
}
