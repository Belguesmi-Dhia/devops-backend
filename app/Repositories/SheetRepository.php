<?php

namespace App\Repositories;


use App\Models\Price;
use App\Models\Sheet;
use App\Models\SheetUser;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;

class SheetRepository
{
    public function getAllSheet($request)
    {
        $pg = false;
        $orderBy = 'created_at';
        $orderByType = "DESC";
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        if ($request->has('orderBy') && $request->orderBy != null) {
            $orderBy = $request->orderBy;
        }
        if ($request->has('orderByType') && $request->orderByType != null) {
            $orderByType = $request->orderByType;
        }
        $Sheets = new Collection();
        $Sheets = Sheet::where(function ($q) use ($filter, $request) {
            $q->where('title', 'LIKE', '%' . $filter . '%');
            if ($request->status) {
                $q->where('status', $request->status);
            }
            if ($request->chapter_id) {
                $q->where('chapter_id', $request->chapter_id);
            }
            if ($request->subject_id) {
                $q->where('subject_id', $request->subject_id);
            }
            if ($request->diploma_id) {
                $q->where('diploma_id', $request->diploma_id);
            }
        })->where('status', 'ACTIVE')
            ->orderBy($orderBy, $orderByType);
        if ($pg) {
            $Sheets = $Sheets->paginate($per_page);
        } else {
            $Sheets = $Sheets->get();
        }
        return $Sheets;

    }

    public function getSheetById($SheetId)
    {
        return Sheet::findOrFail($SheetId);
    }

    public function deleteSheet($SheetId)
    {
        DB::transaction(function () use ($SheetId) {
            Sheet::destroy($SheetId);
        });
    }

    public function createSheet($request)
    {
        //try {
        // DB::transaction(function () use ($request) {
        $sheet = new Sheet();
        $sheet->title = $request->title;
        if ($request->has('description')) {
            $sheet->description = $request->description;
        }
        if ($request->has('price')) {
            $sheet->price = $request->price;
        } else {
            $sheet->price = 11.99;
        }
        if ($request->has('member_price')) {
            $sheet->member_price = $request->member_price;
        } else {
            $sheet->member_price = 4.99;
        }
        if ($request->has('status')) {
            $sheet->status = $request->status;
        }
        if ($request->has('paying')) {
            $sheet->paying = $request->paying;
        }
        if ($request->has('file')) {
            $file = $request->file;
            $name = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move(base_path('/public/pdf/sheets/'), $name); // your folder path
            $sheet->file = env('APP_URL') . '/pdf/sheets/' . $name;

            // Create a new FPDI instance
            $pdf = new Fpdi();

            // Get the number of pages in the original PDF
            $pageCount = $pdf->setSourceFile(base_path('/public/pdf/sheets/') . $name);
            $sheet->pages = $pageCount;
            // Check if the PDF has at least two pages
            if ($pageCount >= 2) {
                // Add the first page to the new PDF
                $pdf->AddPage();
                $template = $pdf->importPage(1);
                $pdf->useTemplate($template);

                // Add the second page to the new PDF
                $pdf->AddPage();
                $template = $pdf->importPage(2);
                $pdf->useTemplate($template);

                // Save the new PDF file
                $newFileName = Str::uuid()->toString() . '.pdf';
                $pdf->Output(base_path('/public/pdf/sheets/') . $newFileName, 'F');

                // Save the file path to the database attribute "free"
                $sheet->free = env('APP_URL') . '/pdf/sheets/' . $newFileName;
            } else {
                // Handle the case when the original PDF has less than two pages
                return 'error pages';
            }


        }
        if ($request->has('image')) {
            $image = $request->image;
            $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
            $image->move(base_path('/public/images/sheets/'), $name); // your folder path
            $sheet->image = env('APP_URL') . '/images/sheets/' . $name;
        }
        $sheet->chapter_id = $request->chapter_id;

        $sheet->subject_id = $request->subject_id;

        $sheet->diploma_id = $request->diploma_id;

        $sheet->save();
        if ($request->prices) {
            foreach ($request->prices as $prc) {
                $price = new Price();
                $price->title = $prc['title'];
                $price->price = $prc['price'];
                $price->status = 'ACTIVE';
                $price->sheet_id = $sheet->id;
                $price->save();
            }
        }
        // });
        // Transaction was successful
        $message = "Transaction completed successfully!";
        /*} catch (QueryException $e) {
            // Exception thrown due to a database error
            $message = "Database error occurred: " . $e->getMessage();
        } catch (\Exception $e) {
            // Other exceptions thrown within the transaction
            $message = $e->getMessage();
        }
        return $message;*/
    }

    public function updateSheet($sheetId, $request)
    {
        $sheet = Sheet::find($sheetId);
        $sheet->title = $request->title;
        if ($request->has('description')) {
            $sheet->description = $request->description;
        }
        if ($request->has('price')) {
            $sheet->price = $request->price;
        }
        if ($request->has('member_price')) {
            $sheet->member_price = $request->member_price;
        }
        if ($request->has('status')) {
            $sheet->status = $request->status;
        }
        if ($request->has('paying')) {
            $sheet->paying = $request->paying;
        }
        if ($request->has('file')) {
            $file = $request->file;
            $name = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move(base_path('/public/pdf/sheets/'), $name); // your folder path
            $sheet->file = env('APP_URL') . '/pdf/sheets/' . $name;

            // Create a new FPDI instance
            $pdf = new Fpdi();

            // Get the number of pages in the original PDF
            $pageCount = $pdf->setSourceFile(base_path('/public/pdf/sheets/') . $name);

            // Check if the PDF has at least two pages
            if ($pageCount >= 2) {
                // Add the first page to the new PDF
                $pdf->AddPage();
                $template = $pdf->importPage(1);
                $pdf->useTemplate($template);

                // Add the second page to the new PDF
                $pdf->AddPage();
                $template = $pdf->importPage(2);
                $pdf->useTemplate($template);

                // Save the new PDF file
                $newFileName = Str::uuid()->toString() . '.pdf';
                $pdf->Output(base_path('/public/pdf/sheets/') . $newFileName, 'F');

                // Save the file path to the database attribute "free"
                $sheet->free = env('APP_URL') . '/pdf/sheets/' . $newFileName;
            } else {
                // Handle the case when the original PDF has less than two pages
                return 'error pages';
            }
        }
        if ($request->has('image')) {
            $image = $request->image;
            $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
            $image->move(base_path('/public/images/sheets/'), $name); // your folder path
            $sheet->image = env('APP_URL') . '/images/sheets/' . $name;
        }
        $sheet->chapter_id = $request->chapter_id;
        $sheet->subject_id = $request->subject_id;
        $sheet->diploma_id = $request->diploma_id;
        $sheet->save();
        Price::where('sheet_id', $sheetId)->delete();
        if ($request->prices) {
            foreach ($request->prices as $prc) {
                $price = new Price();
                $price->title = $prc['title'];
                $price->price = $prc['price'];
                $price->status = 'ACTIVE';
                $price->sheet_id = $sheetId;
                $price->save();
            }
        }
        return $sheet;
    }

    public function createPrice($request)
    {
        $price = new Price();
        $price->title = $request->title;
        $price->price = $request->price;
        $price->status = 'ACTIVE';
        $price->sheet_id = $request->sheet_id;
        $price->save();
    }

    public function updatePrice($id, $request)
    {
        $price = Price::find($id);
        $price->title = $request->title;
        $price->price = $request->price;
        if ($request->status) {
            $price->status = $request->status;
        }
        $price->sheet_id = $request->sheet_id;
        $price->save();
    }

    public function deletePrice($id, $request)
    {
        $price = Price::find($id);
        $price->delete();
    }

    public function buySheet($request)
    {
        $sheet = Sheet::find($request->sheet_id);
        $userId = Auth::user()->id;
        $today = Carbon::today();

        $subscription = Subscription::where('user_id', $userId)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();
        //\Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $price = 0;
        try {
            if ($subscription) {
                $price = $sheet->member_price;
            } else {
                $price = $sheet->price;
            }
           /* $charge = \Stripe\Charge::create([
                'amount' => intval($price * 100), // Amount in cents
                'currency' => 'eur',
                'source' => $request->payment_token, // Token from Stripe.js
                'description' => 'Payment for an order',
            ]);*/
            $paymentIntent = $stripe->paymentIntents->create([
                'amount' => intval($price * 100),
                'currency' => 'eur',
                'metadata' => [
                'payment_type' => 'sheet',
                'sheet_id' => $request->sheet_id,
                 'user_id' => Auth::user()->id
                ],
            ]);
           /* $sheetUser = new SheetUser();
            $sheetUser->user_id = $userId;
            $sheetUser->sheet_id = $request->sheet_id;
            $sheetUser->payment_token = null;
            $sheetUser->amount = $price;
            $sheetUser->save();*/
            // If the charge is successful, return the receipt URL
            return $paymentIntent->client_secret;
        } catch (\Stripe\Exception\CardException $e) {
            // Handle card errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\RateLimitException $e) {
            // Handle rate limit errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            // Handle invalid request errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\AuthenticationException $e) {
            // Handle authentication errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\ApiConnectionException $e) {
            // Handle API connection errors here
            return $e->getMessage();
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle other Stripe API errors here
            return $e->getMessage();
        }
    }

    public function getAllUserSheet($request)
    {
        $pg = false;
        $orderBy = 'created_at';
        $orderByType = "DESC";
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        if ($request->has('orderBy') && $request->orderBy != null) {
            $orderBy = $request->orderBy;
        }
        if ($request->has('orderByType') && $request->orderByType != null) {
            $orderByType = $request->orderByType;
        }
        $Sheets = new Collection();
        $Sheets = Sheet::where(function ($q) use ($filter, $request) {
            $q->where('title', 'LIKE', '%' . $filter . '%');
            if ($request->status) {
                $q->where('status', $request->status);
            }
            if ($request->chapter_id) {
                $q->where('chapter_id', $request->chapter_id);
            }
            if ($request->subject_id) {
                $q->where('subject_id', $request->subject_id);
            }
            if ($request->diploma_id) {
                $q->where('diploma_id', $request->diploma_id);
            }

        })
            ->whereHas("users", function ($q) use ($request) {
                $q->where("user_id", $request->user_id);
            })->orderBy($orderBy, $orderByType);
        if ($pg) {
            $Sheets = $Sheets->paginate($per_page);
        } else {
            $Sheets = $Sheets->get();
        }
        return $Sheets;

    }
}
