use SimpleSoftwareIO\QrCode\Facades\QrCode;

public function gerarPix()
{
    $carrinho = session('carrinho', []);
    if(empty($carrinho)){
        return redirect()->route('home')->withErrors(['msg'=>'Carrinho vazio']);
    }

    $pixs = [];
    $totais = [];

    foreach($carrinho as $id => $item){
        $vendedor = \App\Models\Vendedor::find($item['vendedor_id']);
        $totais[$item['vendedor_id']] = ($totais[$item['vendedor_id']] ?? 0) + $item['preco']*$item['quantidade'];
        $pix = $vendedor->pix ?? '';
        $valor = $totais[$item['vendedor_id']];

        // Gera QR Code PIX como SVG
        $pixs[$item['vendedor_id']] = QrCode::size(200)->generate("00020126360014BR.GOV.BCB.PIX0114$pix520400005303986540{$valor}5802BR5913MATA FOME6009IGARASSU62280515Compra01".date('YmdHi'));
    }

    return view('carrinho.pix', compact('carrinho','totais','pixs'));
}
