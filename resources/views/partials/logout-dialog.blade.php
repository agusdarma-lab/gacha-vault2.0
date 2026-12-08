<dialog data-logout-dialog aria-labelledby="logout-dialog-title" aria-describedby="logout-dialog-message"
        class="m-auto w-[min(24rem,90vw)] rounded-2xl bg-tetsukon p-0 text-white shadow-2xl ring-1 ring-white/10 backdrop:bg-shikkoku/70 backdrop:backdrop-blur-sm">
    <div class="flex flex-col items-center px-6 pb-6 pt-8 text-center">
        <span class="flex size-14 items-center justify-center rounded-full bg-akane-iro/15 text-2xl text-akane-iro ring-8 ring-akane-iro/10">
            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
        </span>
        <h2 id="logout-dialog-title" class="mt-5 text-lg font-extrabold text-white">Keluar dari GachaVault</h2>
        <p id="logout-dialog-message" class="mt-1 text-sm text-geppaku/80">Apakah Anda yakin ingin keluar?</p>

        <div class="mt-6 flex w-full flex-col-reverse gap-2 sm:flex-row">
            <button type="button" data-logout-cancel autofocus
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg border border-white/20 px-4 py-2 text-sm font-semibold text-white/90 transition-all duration-200 ease-out hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>Batal
            </button>
            <button type="button" data-logout-confirm
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-akane-iro px-4 py-2 text-sm font-semibold text-white transition-all duration-200 ease-out hover:bg-akane-iro/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-akane-iro focus-visible:ring-offset-2 focus-visible:ring-offset-tetsukon disabled:cursor-not-allowed disabled:opacity-60">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Ya, Keluar
            </button>
        </div>
    </div>
</dialog>
