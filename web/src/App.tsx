import { useEffect, useState } from 'react'
import './App.css'
import type { ChangeEvent } from 'react'
import { getPositions } from './services/applicationService'
import Queue from './components/Queue'
import type { Position, ApplicationStatus } from './types/application'

const FILTERS: [ApplicationStatus | '', string][] = [
  ['', 'All'],
  ['new', 'New'],
  ['shortlisted', 'Shortlisted'],
  ['declined', 'Declined'],
]

export default function App() {
  const [positions, setPositions] = useState<Position[]>([])
  const [positionId, setPositionId] = useState<number | null>(null)
  const [filter, setFilter] = useState<ApplicationStatus | ''>('')
  const [error, setError] = useState('')

  useEffect(() => {
    const controller = new AbortController()

    getPositions(controller.signal)
      .then((data: Position[]) => {
        setPositions(data)
        setPositionId(data[0]?.id ?? null)
      })
      .catch(() => {
        if (!controller.signal.aborted) {
          setError('Could not load positions. Check the API and refresh.')
        }
      })

    return () => controller.abort()
  }, [])

  const handlePositionChange = (e: ChangeEvent<HTMLSelectElement>) => {
    setPositionId(e.target.value ? Number(e.target.value) : null)
  }

  const handleFilterChange = (e: ChangeEvent<HTMLSelectElement>) => {
    setFilter(e.target.value as ApplicationStatus | '')
  }

  return (
    <main>
      <h1>Application queue</h1>

      {error && <p role="alert">{error}</p>}

      <div className="controls">
        <label>
          Position{' '}
          <select
            value={positionId ?? ''}
            onChange={handlePositionChange}
          >
            {positions.map((position) => (
              <option key={position.id} value={position.id}>
                {position.title}
              </option>
            ))}
          </select>
        </label>

        <label>
          Status{' '}
          <select
            value={filter}
            onChange={handleFilterChange}
          >
            {FILTERS.map(([value, label]) => (
              <option key={value} value={value}>
                {label}
              </option>
            ))}
          </select>
        </label>
      </div>

      {positionId !== null && (
        <Queue
          key={`${positionId}-${filter}`}
          positionId={positionId}
          filter={filter}
        />
      )}
    </main>
  )
}