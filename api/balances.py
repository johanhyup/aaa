# bot/api/balances.py
import ccxt
import json
import os
import sys
from dotenv import load_dotenv

# Load environment variables for API keys
load_dotenv()

BINANCE_API_KEY = os.getenv('BINANCE_API_KEY', '')
BINANCE_SECRET = os.getenv('BINANCE_API_SECRET', '')
UPBIT_API_KEY = os.getenv('UPBIT_ACCESS_KEY', '')
UPBIT_SECRET = os.getenv('UPBIT_SECRET_KEY', '')

def get_empty_data():
    """API 키가 없을 때 빈 데이터 반환"""
    return {
        "binance": {
            "total_usdt": 0,
            "details": {}
        },
        "upbit": {
            "total_usdt": 0,
            "details": {}
        }
    }

# API 키 확인
if not BINANCE_API_KEY or not BINANCE_SECRET:
    print("바이낸스 API 키가 설정되지 않았습니다.", file=sys.stderr)
    
if not UPBIT_API_KEY or not UPBIT_SECRET:
    print("업비트 API 키가 설정되지 않았습니다.", file=sys.stderr)

# API 키가 모두 없으면 빈 데이터만 반환
if (not BINANCE_API_KEY or not BINANCE_SECRET) and (not UPBIT_API_KEY or not UPBIT_SECRET):
    print(json.dumps(get_empty_data()))
    exit()

# 거래소 객체 생성
binance = None
upbit = None

if BINANCE_API_KEY and BINANCE_SECRET:
    try:
        binance = ccxt.binance({
            'apiKey': BINANCE_API_KEY,
            'secret': BINANCE_SECRET,
            'enableRateLimit': True,
            'sandbox': False,  # 실제 환경 사용
        })
    except Exception as e:
        print(f"바이낸스 연결 오류: {str(e)}", file=sys.stderr)

if UPBIT_API_KEY and UPBIT_SECRET:
    try:
        upbit = ccxt.upbit({
            'apiKey': UPBIT_API_KEY,
            'secret': UPBIT_SECRET,
            'enableRateLimit': True,
        })
    except Exception as e:
        print(f"업비트 연결 오류: {str(e)}", file=sys.stderr)

def get_balance(exchange):
    if not exchange:
        return {'total': {}, 'free': {}, 'used': {}}
        
    try:
        balance = exchange.fetch_balance()
        print(f"{exchange.name} 연결 성공! 잔고 조회 완료.", file=sys.stderr)
        return balance
    except Exception as e:
        error_msg = str(e)
        if "no_authorization_ip" in error_msg:
            print(f"잔고 조회 오류 ({exchange.name}): IP 주소가 인증되지 않았습니다. 업비트 개발자센터에서 현재 IP를 추가하세요.", file=sys.stderr)
        else:
            print(f"잔고 조회 오류 ({exchange.name}): {error_msg}", file=sys.stderr)
        return {'total': {}, 'free': {}, 'used': {}}

def get_usdt_value(exchange, balance, tickers):
    details = {}
    total_usdt = 0
    for asset, info in balance['total'].items():
        amount = info
        if amount > 0:
            usdt_value = 0
            if asset == 'USDT':
                usdt_value = amount
            elif asset == 'KRW' and exchange.name == 'Upbit':
                pair = 'USDT/KRW'
                if pair in tickers:
                    price = tickers[pair]['last']
                    usdt_value = amount / price if price > 0 else 0
            else:
                pair = asset + '/USDT'
                if pair in tickers:
                    price = tickers[pair]['last']
                    usdt_value = amount * price
                else:
                    # Fallback to asset/BTC * BTC/USDT
                    btc_pair = asset + '/BTC'
                    usdt_pair = 'BTC/USDT'
                    if btc_pair in tickers and usdt_pair in tickers:
                        btc_price = tickers[btc_pair]['last']
                        usdt_price = tickers[usdt_pair]['last']
                        usdt_value = amount * btc_price * usdt_price

            details[asset] = {
                'amount': round(amount, 8),
                'free': round(balance['free'].get(asset, 0), 8),
                'used': round(balance['used'].get(asset, 0), 8),
                'usdt_value': round(usdt_value, 2)
            }
            total_usdt += usdt_value

    return total_usdt, details

def main():
    binance_balance = {}
    upbit_balance = {}
    
    # 바이낸스 잔고 조회
    if binance:
        binance_balance = get_balance(binance)
    
    # 업비트 잔고 조회  
    if upbit:
        upbit_balance = get_balance(upbit)

    # 티커 정보 조회 (바이낸스 우선, 없으면 업비트)
    tickers = {}
    try:
        if binance:
            tickers = binance.fetch_tickers()
        elif upbit:
            tickers = upbit.fetch_tickers()
    except Exception as e:
        print(f"티커 조회 오류: {str(e)}", file=sys.stderr)

    # USDT 가치 계산
    binance_usdt, binance_details = 0, {}
    upbit_usdt, upbit_details = 0, {}
    
    if binance and binance_balance:
        binance_usdt, binance_details = get_usdt_value(binance, binance_balance, tickers)
        
    if upbit and upbit_balance:
        upbit_usdt, upbit_details = get_usdt_value(upbit, upbit_balance, tickers)

    output = {
        'binance': {
            'total_usdt': round(binance_usdt, 2) if binance_usdt else 0,
            'details': binance_details
        },
        'upbit': {
            'total_usdt': round(upbit_usdt, 2) if upbit_usdt else 0,
            'details': upbit_details
        }
    }

    # JSON을 예쁘게 출력하고 숫자 반올림
    json_output = json.dumps(output, indent=2, ensure_ascii=False, default=str)
    print(json_output)

if __name__ == '__main__':
    main()