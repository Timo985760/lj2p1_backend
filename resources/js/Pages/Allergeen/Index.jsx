import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import Pagination from '@/Components/Pagination';

export default function Index({
    auth,
    allergenen,
    selectedAllergeenId,
    producten,
    errorMessage,
    pagination,
}) {
    const [allergeenId, setAllergeenId] = useState(
        selectedAllergeenId ? String(selectedAllergeenId) : ''
    );

    const handleFilterSubmit = (e) => {
        e.preventDefault();
        const params = {};
        if (allergeenId) {
            params.allergeenId = allergeenId;
        }
        router.get('/overzicht-allergenen', params, {
            preserveState: false,
        });
    };

    const baseUrl = selectedAllergeenId
        ? `/overzicht-allergenen?allergeenId=${selectedAllergeenId}`
        : '/overzicht-allergenen';

    const buildLeverancierUrl = (productId) => {
        return selectedAllergeenId
            ? `/overzicht-allergenen/leverancier/${productId}?allergeenId=${selectedAllergeenId}`
            : `/overzicht-allergenen/leverancier/${productId}`;
    };

    const content = (
        <div className="py-8">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                {/* Header volgens Wireframe-02 */}
                <div className="mb-6 flex flex-col items-start justify-between gap-4 border-b border-gray-200 pb-5 sm:flex-row sm:items-center dark:border-zinc-800">
                    <div>
                        <div className="flex items-center gap-2">
                            <span className="rounded bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                Jamin Manager - Opdracht 4
                            </span>
                        </div>
                        <h1 className="mt-2 text-3xl font-bold tracking-tight text-gray-900 underline decoration-emerald-500 decoration-4 underline-offset-8 dark:text-zinc-100">
                            Overzicht Allergenen
                        </h1>
                        <p className="mt-2 text-sm text-gray-600 dark:text-zinc-400">
                            Overzicht van producten die allergenen bevatten (gesorteerd A-Z op productnaam). Selecteer een allergeen en klik op het vraagteken voor leveranciergegevens.
                        </p>
                    </div>
                </div>

                {/* Validatiefoutmelding bij ongeldig allergeenId */}
                {errorMessage && (
                    <div
                        id="allergeen-fout-melding"
                        className="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm font-medium text-amber-800 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-200"
                    >
                        {errorMessage}
                    </div>
                )}

                {/* Keuzelijst + Maak Selectie knop volgens Wireframe-02 */}
                <form
                    onSubmit={handleFilterSubmit}
                    className="mb-6 flex flex-wrap items-center gap-3 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900"
                    id="allergeen-filter-form"
                >
                    <label
                        htmlFor="allergeen-select"
                        className="text-sm font-semibold text-gray-800 dark:text-zinc-200"
                    >
                        Allergeen:
                    </label>
                    <select
                        id="allergeen-select"
                        name="allergeenId"
                        value={allergeenId}
                        onChange={(e) => setAllergeenId(e.target.value)}
                        className="min-w-[220px] rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100"
                    >
                        <option value="">-- Alle allergenen --</option>
                        {allergenen &&
                            allergenen.map((alg) => (
                                <option key={alg.id} value={String(alg.id)}>
                                    {alg.naam}
                                </option>
                            ))}
                    </select>
                    <button
                        type="submit"
                        id="btn-maak-selectie"
                        className="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    >
                        Maak Selectie
                    </button>
                    {selectedAllergeenId && (
                        <Link
                            href="/overzicht-allergenen"
                            id="btn-reset-selectie"
                            className="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        >
                            Toon alles
                        </Link>
                    )}
                </form>

                {/* Tabel volgens Wireframe-02 */}
                <div className="overflow-hidden rounded-lg border border-gray-300 bg-white shadow dark:border-zinc-700 dark:bg-zinc-900">
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-gray-300 text-left dark:divide-zinc-700">
                            <thead className="bg-gray-100 dark:bg-zinc-800">
                                <tr>
                                    <th
                                        scope="col"
                                        className="py-3.5 pl-6 pr-3 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Naam Product
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Naam Allergeen
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Omschrijving
                                    </th>
                                    <th
                                        scope="col"
                                        className="px-3 py-3.5 text-center text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        Aantal Aanwezig
                                    </th>
                                    <th
                                        scope="col"
                                        className="py-3.5 pl-3 pr-6 text-center text-sm font-bold text-gray-900 dark:text-zinc-100"
                                    >
                                        info
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                                {producten && producten.length > 0 ? (
                                    producten.map((item) => (
                                        <tr
                                            key={`${item.productId}-${item.allergeenId}`}
                                            className="transition hover:bg-emerald-50/40 dark:hover:bg-zinc-800/60"
                                            id={`allergeen-product-row-${item.productId}-${item.allergeenId}`}
                                        >
                                            <td className="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-semibold text-gray-900 dark:text-zinc-100">
                                                {item.productNaam}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-4 text-sm font-medium text-emerald-700 dark:text-emerald-400">
                                                {item.allergeenNaam}
                                            </td>
                                            <td className="px-3 py-4 text-sm text-gray-700 dark:text-zinc-300">
                                                {item.allergeenOmschrijving}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-4 text-center text-sm font-semibold text-gray-900 dark:text-zinc-100">
                                                {item.aantalAanwezig !== null && item.aantalAanwezig !== undefined
                                                    ? item.aantalAanwezig
                                                    : '0'}
                                            </td>
                                            <td className="whitespace-nowrap py-4 pl-3 pr-6 text-center">
                                                <Link
                                                    href={buildLeverancierUrl(item.productId)}
                                                    title={`Bekijk leverancier gegevens van ${item.productNaam}`}
                                                    id={`info-btn-${item.productId}-${item.allergeenId}`}
                                                    className="inline-flex h-8 w-8 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50 text-base font-bold text-emerald-700 transition hover:bg-emerald-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 dark:hover:bg-emerald-600 dark:hover:text-white"
                                                    aria-label={`Leverancier info voor ${item.productNaam}`}
                                                >
                                                    ?
                                                </Link>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td
                                            colSpan="5"
                                            className="py-8 text-center text-sm text-gray-500 dark:text-zinc-400"
                                        >
                                            Geen producten met dit allergeen gevonden.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Server-side Pagination (max 4 records per pagina) */}
                <Pagination pagination={pagination} baseUrl={baseUrl} />

                {/* Bottom Right Home Button */}
                <div className="mt-6 flex justify-end">
                    <Link
                        href="/dashboard"
                        id="btn-home"
                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                    >
                        Home
                    </Link>
                </div>
            </div>
        </div>
    );

    return (
        <>
            <Head title="Overzicht Allergenen" />
            <AuthenticatedLayout
                header={
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-zinc-100">
                        Overzicht Allergenen
                    </h2>
                }
            >
                {content}
            </AuthenticatedLayout>
        </>
    );
}
