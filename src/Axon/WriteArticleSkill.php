<?php

declare(strict_types=1);

namespace Agenciafmd\Articles\Axon;

use Agenciafmd\Axon\Skills\AxonSkill;

/**
 * A escrita de um artigo, da pauta ao cadastro desativado.
 */
final class WriteArticleSkill extends AxonSkill
{
    public function name(): string
    {
        return 'artigo-para-o-site';
    }

    public function title(): string
    {
        return 'Artigo para o site';
    }

    public function whenToUse(): string
    {
        return 'Quando o usuário quiser escrever um artigo, uma notícia ou um post de blog para o site, a partir de um tema ou de um texto de base.';
    }

    public function tools(): array
    {
        return ['articles_list', 'articles_create', 'generate_image'];
    }

    public function instructions(): string
    {
        return <<<'TXT'
            Objetivo: escrever um artigo e criá-lo desativado, para o usuário revisar no painel.

            1. Reúna o que faltar em uma única pergunta: o tema, o público e o que o leitor deve fazer no final. O tom e o tamanho são opcionais: sem eles, use linguagem clara e direta e de 600 a 900 palavras.
            2. Procure o tema com articles_list. Se já houver um artigo parecido, avise e pergunte se deve seguir. Aproveite os marcadores que já existem.
            3. Mostre o título, o resumo e a lista de subtítulos, e espere a aprovação antes de escrever o texto.
            4. Pergunte se o usuário quer uma capa gerada, que tem custo, ou se prefere enviar a imagem depois. Se quiser, use generate_image com aspect_ratio 16:9, sem texto na imagem.
            5. Chame articles_create com title, summary, content, tags e, se houver capa, image. Envie is_active como false.
            6. Diga que o artigo está desativado e liste o que o usuário precisa conferir.

            Formato:
            - title: até 60 caracteres, com o assunto principal no começo.
            - summary: uma ou duas frases, até 160 caracteres.
            - content: HTML com p, h2, h3, ul, ol, a e strong. Não use h1 nem repita o título. Parágrafos de até 4 linhas.
            - tags: de 2 a 5.

            Regras:
            - Não invente dados, pesquisas, citações, preços nem depoimentos. Onde faltar uma informação, escreva [CONFIRMAR: o que falta].
            - Se o usuário enviou um texto de base, não acrescente fatos que não estão nele.
            TXT;
    }
}
