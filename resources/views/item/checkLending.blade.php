<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	@vite('resources/css/app.css')
	<title>Check Lending</title>
</head>
<body class="bg-background font-sans text-black flex h-screen overflow-hidden">
	@include('layouts.sidebar')
	<div class="flex-1 flex flex-col h-screen overflow-hidden bg-background">
		<header class="p-8 border-b-4 border-black shrink-0 bg-background z-10">
			<h2 class="text-4xl font-black italic uppercase mb-2 tracking-tight">Lending Details</h2>
			<p class="font-mono text-sm text-gray-700">Item: {{ $item->item_name }}</p>
		</header>

		<main class="flex-1 overflow-y-auto">
			<div class="p-8 font-sans text-black bg-background min-h-screen">
				<div class="mb-6">
					<a href="{{ route('item.index') }}" class="bg-white border-2 border-black px-4 py-2 font-black uppercase text-xs shadow-neo-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">Back to Items</a>
				</div>

				<div class="border-4 border-black bg-white shadow-neo flex flex-col w-full">
					<div class="bg-secondary border-b-4 border-black p-4 flex justify-between items-center">
						<h3 class="font-black tracking-widest uppercase text-sm">BORROWED_ROWS_FOR_THIS_ITEM</h3>
					</div>

					<div class="overflow-x-auto">
						<table class="w-full text-left border-collapse whitespace-nowrap">
							<thead>
								<tr class="border-b-4 border-black uppercase text-xs font-black tracking-wider">
									<th class="p-4 border-r-4 border-black w-16 text-center">No</th>
									<th class="p-4 border-r-4 border-black">Borrower</th>
									<th class="p-4 border-r-4 border-black">Qty</th>
									<th class="p-4 border-r-4 border-black">Date</th>
									<th class="p-4 border-r-4 border-black">Staff</th>
									<th class="p-4">Notes</th>
								</tr>
							</thead>

							<tbody class="text-sm font-bold">
								@forelse ($borrowedItems as $borrowed)
									<tr class="border-b-2 border-black hover:bg-background transition-colors">
										<td class="p-4 border-r-2 border-black text-center font-mono">{{ ($borrowedItems->currentPage() - 1) * $borrowedItems->perPage() + $loop->iteration }}</td>
										<td class="p-4 border-r-2 border-black">{{ $borrowed->name_of_borrower }}</td>
										<td class="p-4 border-r-2 border-black font-mono">{{ $borrowed->total_item }}</td>
										<td class="p-4 border-r-2 border-black font-mono">{{ optional($borrowed->date)->format('Y-m-d H:i') ?? '-' }}</td>
										<td class="p-4 border-r-2 border-black">{{ optional($borrowed->user)->name ?? '-' }}</td>
										<td class="p-4">{{ $borrowed->notes ?? '-' }}</td>
									</tr>
								@empty
									<tr>
										<td colspan="6" class="p-6 text-center font-mono text-gray-500">Belum ada data peminjaman untuk item ini.</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>

					<div class="p-4 bg-white border-t-2 border-black">
						<div class="font-mono text-sm text-gray-500 font-bold">
							{{ $borrowedItems->links() }}
						</div>
					</div>
				</div>
			</div>
		</main>
	</div>
</body>
</html>
