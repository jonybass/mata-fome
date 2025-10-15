<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alimento;
use App\Models\Vendedor;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CarrinhoController extends Controller
{
    // Ver carrinho
    public function ver()
    {
        $carrinho = session('carrinho', []);
        return view('carrinho.ver', compact('carrinho'));
    }

    // Adicionar alimento ao carrinho
    public function adicionar(Request $r, $id)
    {
        $alimento = Alimento::findOrFail($id);
        $quantidade = (int)$r->quantidade;
        $preco = (float)$r->preco;

        if ($quantidade < 1 || $quantidade > $alimento->quantidade) {
            return back()->withErrors(['msg' => 'Quantidade inválida']);
        }

        $carrinho = session('carrinho', []);

        if (isset($carrinho[$id])) {
            $nova_quantidade = $carrinho[$id]['quantidade'] + $quantidade;
            if ($nova_quantidade > $alimento->quantidade) {
                return back()->withErrors(['msg' => 'Quantidade ultrapassa o estoque']);
            }
            $carrinho[$id]['quantidade'] = $nova_quantidade;
            $carrinho[$id]['preco'] = $preco;
        } else {
            $carrinho[$id] = [
                'nome' => $alimento->nome,
                'quantidade' => $quantidade,
                'preco' => $preco,
                'vendedor_id' => $alimento->vendedor_id,
                'imagem' => $alimento->imagem 
            ];
        }

        session(['carrinho' => $carrinho]);
        return back()->with('sucesso', 'Alimento adicionado ao carrinho');
    }

    // Remover alimento do carrinho
    public function remover($id)
    {
        $carrinho = session('carrinho', []);
        if (isset($carrinho[$id])) {
            unset($carrinho[$id]);
            session(['carrinho' => $carrinho]);
        }
        return back()->with('sucesso', 'Alimento removido do carrinho');
    }

    // Finalizar pedido: gerar QR Code PIX por vendedor
    public function checkout()
    {
        $carrinho = session('carrinho', []);
        if (empty($carrinho)) {
            return redirect()->route('home')->withErrors(['msg' => 'Carrinho vazio']);
        }

        $totais = [];
        foreach ($carrinho as $item) {
            $totais[$item['vendedor_id']] = ($totais[$item['vendedor_id']] ?? 0) + ($item['preco'] * $item['quantidade']);
        }

        $pixs = [];
        foreach ($totais as $vendedor_id => $total) {
            $vendedor = Vendedor::find($vendedor_id);
            if (!$vendedor || empty($vendedor->pix)) {
                $pixs[$vendedor_id] = null;
                continue;
            }

            $pix = preg_replace('/\D/', '', $vendedor->pix); // remove caracteres não numéricos
            $valor = number_format($total, 2, '.', '');
            $txid = 'COMP' . date('YmdHi') . $vendedor_id;

            $payload = $this->createPixPayload($pix, $valor, $txid);

            // ✅ Gera o QR Code que o app do banco reconhece
            $qr = QrCode::size(200)->generate($payload);
            $pixs[$vendedor_id] = $qr;
        }

        return view('carrinho.checkout', compact('carrinho', 'totais', 'pixs'));
    }

    // Confirmar pagamento: atualiza estoque e limpa carrinho
    public function confirmarPagamento()
    {
        $carrinho = session('carrinho', []);
        foreach ($carrinho as $id => $item) {
            $alimento = Alimento::find($id);
            if ($alimento) {
                $alimento->quantidade -= $item['quantidade'];
                if ($alimento->quantidade < 0) $alimento->quantidade = 0;
                $alimento->save();
            }
        }

        session()->forget('carrinho');

        return view('carrinho.pago');
    }

    // --- Helpers PIX ---
    private function tlv(string $id, string $value): string
    {
        $len = str_pad(strlen($value), 2, '0', STR_PAD_LEFT);
        return $id . $len . $value;
    }

    private function crc16(string $payload): string
    {
        $crc = 0xFFFF;
        $poly = 0x1021;
        $bytes = unpack('C*', $payload);
        foreach ($bytes as $b) {
            $crc ^= ($b << 8);
            for ($i = 0; $i < 8; $i++) {
                if (($crc & 0x8000) !== 0) {
                    $crc = (($crc << 1) ^ $poly) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }
        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    private function createPixPayload(string $pixKey, string $amount = null, string $txid = ''): string
    {
        $merchantName = 'MATA FOME';
        $merchantCity = 'IGARASSU';

        $payload = '';
        $payload .= $this->tlv('00', '01');
        $mai = $this->tlv('00', 'BR.GOV.BCB.PIX') . $this->tlv('01', $pixKey);
        $payload .= $this->tlv('26', $mai);
        $payload .= $this->tlv('52', '0000');
        $payload .= $this->tlv('53', '986');
        if (!empty($amount)) {
            $payload .= $this->tlv('54', $amount);
        }
        $payload .= $this->tlv('58', 'BR');
        $payload .= $this->tlv('59', $merchantName);
        $payload .= $this->tlv('60', $merchantCity);
        $adf = $this->tlv('05', $txid ?: '');
        $payload .= $this->tlv('62', $adf);

        $payloadToCrc = $payload . '63' . '04';
        $crc = $this->crc16($payloadToCrc);
        $payload .= '63' . '04' . $crc;

        return $payload;
    }
}
