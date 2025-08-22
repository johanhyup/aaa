# bot/api/balances.py
import ccxt
import json
import os
from dotenv import load_dotenv

# Load environment variables for API keys
load_dotenv()

BINANCE_API_KEY = os.getenv('BINANCE_API_KEY', '')
BINANCE_SECRET = os.getenv('BINANCE_SECRET', '')
UPBIT_API_KEY = os.getenv('UPBIT_API_KEY', '')
UPBIT_SECRET = os.getenv('UPBIT_SECRET', '')

def get_mock_data():
    """API 키가 없을 때 사용할 Mock 데이터"""
    return {
        "binance": {
            "total_usdt": 12500.75,
            "details": {
                "USDT": {"amount": 5000.00, "usdt_value": 5000.00},
                "BTC": {"amount": 0.15, "usdt_value": 7000.00},
                "ETH": {"amount": 0.25, "usdt_value": 500.75}
            }
        },
        "upbit": {
            "total_usdt": 8750.25,
            "details": {
                "KRW": {"amount": 5000000, "usdt_value": 3750.00},
                "XRP": {"amount": 10000, "usdt_value": 5000.25}
            }
        }
    }

# API 키가 없으면 Mock 데이터 사용
if not BINANCE_API_KEY or not BINANCE_SECRET or not UPBIT_API_KEY or not UPBIT_SECRET:
    print(json.dumps(get_mock_data()))
    exit()

binance = ccxt.binance({
    'apiKey': BINANCE_API_KEY,
    'secret': BINANCE_SECRET,
    'enableRateLimit': True,
})

upbit = ccxt.upbit({
    'apiKey': UPBIT_API_KEY,
    'secret': UPBIT_SECRET,
    'enableRateLimit': True,
})

def get_balance(exchange):
    try:
        return exchange.fetch_balance()
    except Exception as e:
        print(f"잔고 조회 오류 ({exchange.name}): {str(e)}")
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
                'amount': amount,
                'free': balance['free'].get(asset, 0),
                'used': balance['used'].get(asset, 0),
                'usdt_value': usdt_value
            }
            total_usdt += usdt_value

    return total_usdt, details

def main():
    binance_balance = get_balance(binance)
    upbit_balance = get_balance(upbit)

    # Use Binance for tickers as it has more USDT pairs
    try:
        tickers = binance.fetch_tickers()
    except Exception as e:
        print(f"티커 조회 오류: {str(e)}")
        tickers = {}

    binance_usdt, binance_details = get_usdt_value(binance, binance_balance, tickers)
    upbit_usdt, upbit_details = get_usdt_value(upbit, upbit_balance, tickers)

    output = {
        'binance': {
            'total_usdt': binance_usdt,
            'details': binance_details
        },
        'upbit': {
            'total_usdt': upbit_usdt,
            'details': upbit_details
        }
    }

    print(json.dumps(output, default=str))

if __name__ == '__main__':
    main()