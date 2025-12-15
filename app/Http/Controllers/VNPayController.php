<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Eloquent\OrderEloquentRepository;
use Illuminate\Support\Facades\Log;

class VNPayController extends Controller
{
    private $vnp_TmnCode;
    private $vnp_HashSecret;
    private $vnp_Url;
    private $vnp_Returnurl;
    private $vnp_IpnUrl;
    private $startTime;
    private $expire;

    protected $orderRepository;

    /**
     * Khởi tạo Controller và các biến cấu hình từ config/vnpay.php
     * @param OrderEloquentRepository $orderRepository
     */
    public function __construct(OrderEloquentRepository $orderRepository) {
        $this->orderRepository = $orderRepository;

        // Lấy các tham số cấu hình từ file config/vnpay.php
        $this->vnp_TmnCode = config('vnpay.tmnCode');
        $this->vnp_HashSecret = config('vnpay.hashSecret');
        $this->vnp_Url = config('vnpay.url.payment');
        
        // Thiết lập URL trả về (Return URL) và IPN URL
        $this->vnp_Returnurl = route("vnp_return"); 
        $this->vnp_IpnUrl = route("vnp_ipn"); 
        
        // Thiết lập thời gian giao dịch
        $this->startTime = date("YmdHis");
        $this->expire = date('YmdHis', strtotime('+15 minutes', strtotime($this->startTime)));
    }

    /**
     * Danh sách trạng thái giao dịch (vnp_TransactionStatus)
     * Đây là mã trạng thái mà VNPAY trả về trong trường hợp IPN hoặc ReturnUrl
     */
    public $vnp_TransactionStatus_List = [
        '00' => 'Giao dịch thành công',
        '02' => 'Chưa thanh toán',
        '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (Fraud Detection)',
        '09' => 'Giao dịch không thành công do: Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking',
        '10' => 'Giao dịch không thành công do: Xác thực thông tin thẻ/tài khoản không đúng quá 3 lần',
        '11' => 'Giao dịch không thành công do: Đã hết hạn chờ thanh toán',
        '12' => 'Giao dịch không thành công do: Thẻ/Tài khoản bị khóa',
        '13' => 'Giao dịch không thành công do: Nhập sai mật khẩu xác thực giao dịch (OTP)',
        '24' => 'Giao dịch không thành công do: Khách hàng hủy giao dịch',
        '51' => 'Giao dịch không thành công do: Tài khoản không đủ số dư',
        '65' => 'Giao dịch không thành công do: Tài khoản đã vượt quá hạn mức giao dịch trong ngày',
        '75' => 'Ngân hàng thanh toán đang bảo trì',
        '79' => 'Giao dịch không thành công do: Nhập sai mật khẩu thanh toán quá số lần quy định',
        '99' => 'Lỗi không xác định / Lỗi hệ thống'
    ];

    /**
     * Tạo yêu cầu thanh toán và chuyển hướng đến cổng VNPAY
     * @param Request $request
     */
    public function createPayment(Request $request) {
        $vnp_TxnRef = $request->session()->get('orderId');
        $vnp_Amount = $request->session()->get('amount');

        if (!is_numeric($vnp_Amount) || $vnp_Amount <= 0 || !$vnp_TxnRef) {
            return redirect()->route('cart')->with('error', 'Số tiền hoặc mã giao dịch không hợp lệ.');
        }

        // Ưu tiên dùng Request facade của Laravel
        $vnp_Locale = $request->input('language', 'vn'); 
        $vnp_BankCode = $request->input('bankCode'); 
        $vnp_IpAddr = $request->ip(); 

        $inputData = array(
            "vnp_Version" => config('vnpay.version'),
            "vnp_TmnCode" => $this->vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount * 100, // Đơn vị là Đồng
            "vnp_Command" => config('vnpay.command'),
            "vnp_CreateDate" => $this->startTime,
            "vnp_CurrCode" => config('vnpay.currCode'),
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => "Thanh toan GD:" . $vnp_TxnRef,
            "vnp_OrderType" => config('vnpay.orderType'),
            "vnp_ReturnUrl" => $this->vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
            "vnp_ExpireDate" => $this->expire,
            "vnp_Bill_Mobile" => $request->session()->get('phone_number') ?? null,
            "vnp_IpnUrl" => $this->vnp_IpnUrl,
        );

        if ($vnp_BankCode) {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }

        // Sắp xếp dữ liệu và tạo chuỗi Hash
        ksort($inputData);
        $hashData = http_build_query($inputData, '', '&'); 
        $vnpSecureHash = hash_hmac('sha512', $hashData, $this->vnp_HashSecret);

        // Tạo URL cuối cùng và chuyển hướng
        $vnp_Url = $this->vnp_Url . "?" . $hashData;
        $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;

        return redirect()->away($vnp_Url);
    }
    
    /**
     * Xử lý kết quả trả về từ VNPAY (cho Khách hàng)
     * @param Request $request
     */
    public function Returnurl(Request $request) {
        $vnp_Response = $request->all();
        $vnpSecureHash = $vnp_Response['vnp_SecureHash'] ?? null;
        unset($vnp_Response['vnp_SecureHash']);

        // Xác thực chữ ký Hash
        ksort($vnp_Response);
        $hashData = http_build_query($vnp_Response, '', '&');
        $secureHash = hash_hmac('sha512', $hashData, $this->vnp_HashSecret);

        $orderId = $vnp_Response['vnp_TxnRef'] ?? null; 
        
        if ($secureHash === $vnpSecureHash) {
            
            $RspCode = $vnp_Response['vnp_ResponseCode'] ?? '99';
            $TxnStatus = $vnp_Response['vnp_TransactionStatus'] ?? '99';
            
            $statusDescription = $this->vnp_TransactionStatus_List[$TxnStatus] ?? 'Lỗi không xác định.';

            $order = $this->orderRepository->find($orderId);

            if ($RspCode == '00' && $order) {
                // Chỉ hiển thị thành công. Việc cập nhật DB đã được xử lý ở IPN.
                $request->session()->forget(['orderId', 'amount']);
                return redirect()->route('orderDetail', ['id' => $orderId])
                                 ->with('success', 'Thanh toán thành công. Mã giao dịch VNPAY: ' . $vnp_Response['vnp_TransactionNo'] . '. Trạng thái: ' . $statusDescription);
            } elseif ($order) {
                // Hiển thị thất bại
                return redirect()->route('orderDetail', ['id' => $orderId])
                                 ->with('error', 'Thanh toán thất bại. Trạng thái: ' . $statusDescription);
            } else {
                // Không tìm thấy đơn hàng, khả năng là lỗi trong quá trình tạo đơn ban đầu
                return redirect()->route('cart')->with('error', 'Lỗi: Không tìm thấy đơn hàng tương ứng.');
            }
        } else {
            // Lỗi bảo mật, chữ ký không khớp
            Log::warning("VNPAY Return URL: Lỗi xác thực chữ ký (Mã tham chiếu: {$orderId})");
            return redirect()->route('cart')->with('error', 'Lỗi bảo mật: Dữ liệu giao dịch không hợp lệ.');
        }
    }
    
    /**
     * Xử lý IPN (Instant Payment Notification) từ VNPAY - Cập nhật trạng thái đơn hàng
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function vnpayIpn(Request $request) {
        $data = $request->all();
        $secureHash = $data['vnp_SecureHash'] ?? null;
        unset($data['vnp_SecureHash']);

        ksort($data);
        $hashData = http_build_query($data, '', '&');
        $mySecureHash = hash_hmac('sha512', $hashData, $this->vnp_HashSecret);

        $orderId = $data['vnp_TxnRef'] ?? null;
        $rspCode = $data['vnp_ResponseCode'] ?? '99';
        $vnpAmount = ($data['vnp_Amount'] ?? 0) / 100;
        $vnp_TransactionStatus = $data['vnp_TransactionStatus'] ?? '99';

        $order = $this->orderRepository->find($orderId);

        // 1. Kiểm tra Checksum (Bảo mật)
        if ($mySecureHash !== $secureHash) {
            Log::warning("VNPAY IPN: Invalid Checksum for Order: {$orderId}");
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid Checksum']);
        }
        
        // 2. Kiểm tra đơn hàng tồn tại
        if (!$order) {
            Log::warning("VNPAY IPN: Order not found: {$orderId}");
            return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
        }

        // 3. Kiểm tra số tiền (Bảo mật)
        if ($order->total_amount != $vnpAmount) { 
            Log::error("VNPAY IPN: Invalid amount. Order: {$orderId}, VNPAY Amt: {$vnpAmount}, DB Amt: {$order->total_amount}");
            return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
        }
        
        // 4. Kiểm tra trạng thái đơn hàng (đã xác nhận chưa)
        // Giả định '1' là đã thanh toán
        if ($order->payment_status == '1') {
            Log::info("VNPAY IPN: Order already confirmed: {$orderId}");
            return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
        }
        
        // 5. Xử lý cập nhật DB
        if ($rspCode == '00' && $vnp_TransactionStatus == '00') {
            // Giao dịch thành công
            $this->orderRepository->update(
                [
                    'order_code' => $data['vnp_TransactionNo'],
                    'payment_method' => "VNPAY",
                    'payment_status' => '1', // Đã thanh toán
                    'vnp_TransactionStatus' => $vnp_TransactionStatus,
                    'paid_at' => date('Y-m-d H:i:s'),
                ], 
                $orderId
            );
            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
        } else {
            // Giao dịch thất bại (Hủy, hết hạn, từ chối,...)
            $this->orderRepository->update(
                [
                    'vnp_TransactionStatus' => $vnp_TransactionStatus,
                    'payment_status' => '2', // Cập nhật trạng thái thất bại (tùy theo quy ước DB của bạn)
                ], 
                $orderId
            );
            // Dù cập nhật DB là thất bại, vẫn trả về RspCode '00' để xác nhận VNPAY đã gửi thành công
            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success (Transaction Failed)']);
        }
    }
}