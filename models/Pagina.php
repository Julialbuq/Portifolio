<?php
// MODEL: disponibiliza os dados das páginas.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'Julia',
                
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'Sobre mim',
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'Contato',
                
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}
